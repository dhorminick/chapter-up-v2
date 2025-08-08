<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illumiate\Support\Facades\Session;
use App\Models\AdminModel;
use App\Models\SettingModel;
use App\Models\DoctorModel;
use App\Models\FeatureModel;
use App\Models\GroupModel;
use App\Models\PackageModel;
use App\Models\SubscriptionModel;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Laravel\Cashier\Subscription;
use PDO;
use Stripe;
use Srmklive\PayPal\Services\PayPal as PayPalClient;

class paymentController extends Controller
{
    //
    public function Index($did)
    {
        // dd($did);
        // did is doctor id

        session()->put('did', $did);
        $groups = GroupModel::all();
        $packages = PackageModel::all();
        $features = FeatureModel::all();
        return view('client.price', compact('groups', 'packages', 'features'));
    }
    public function plan($pid)
    {
        // dd($pid);
        // pp is package price
        // session()->put('pid', $pid.'00');
        session()->put('pid', $pid);
        return view('client.payment');
    }
    // user-dashboard packages
    public function Userplan(Request $req)
    {
        // subscription id
        // $sid = session()->get('sid');
        // user id
        // $uid = session()->get('lastid');
        // doctor id
        // $did = session()->get('did');
        // price
        // $price = session()->get('price');
        // package_id
        // $pid = session()->get('pid');  
        // admin's id
        $admin_id = session()->get('admin');
        $packageID = DB::table('users')
            ->join('subscriptions', 'users.id', '=', 'subscriptions.user_id')
            ->select('user_id', 'package_id', 'subscriptions.id')
            ->where('user_id', '=', $admin_id->id)
            ->latest('subscriptions.created_at', 'subscriptions.id', 'user_id')
            ->first();
        $pid = $packageID->package_id;
        $myPackage = PackageModel::where('id', '=', $pid)->first();
        $packages = PackageModel::all();
        $features = FeatureModel::all();
        return view('client.dashboard.user-packages.mypackage', compact('myPackage', 'packages', 'features'));
    }
    public function payment(Request $req)
    {
        // get payment keys
        $setting = SettingModel::get()->first();
        $uid = session()->get('lastid');
        $did = session()->get('did');
        $id = session()->get('admin');
        // dd($id);
        $pid = session()->get('pid');
        // dd($pid);
        // $prices = PackageModel::all();
        // foreach($prices as $price)
        $packModel = PackageModel::where('id', '=', $pid)->first();
        $price = $packModel->price;
        // dd($price); 
        // dd($did);


        // time stamp after 7 days
        $date = now()->toDateTimeString();
        $date = strtotime($date);
        $date = strtotime("+7 day", $date);


        // get user info from db
        $client = AdminModel::find($uid);
        // dd($client);
        Stripe\Stripe::setApiKey($setting->stripe_skey);
        $stripe = new \Stripe\StripeClient($setting->stripe_skey);
        // dd($stripe);

        // Stripe\Stripe::setApiKey(env('STRIPE_SECRET'));
        // $stripe = new \Stripe\StripeClient(env('STRIPE_SECRET'));
        // to generate stripe token
        $token = $stripe->tokens->create([
            'card' => [
                'number' => intval($req->cardNumber),
                'exp_month' => intval($req->expiryMonth),
                'exp_year' => intval($req->expiryYear),
                'cvc' => intval($req->cvv),
            ],
        ]);
        // dd($token);
        // to create customer
        $customer = \Stripe\Customer::create([
            'name' => $client->username,
            'address' => [
                'city' => $client->city,
                'state' => 'CA',
                'country' => 'US',
            ],
            'email' => $client->email,
            'source' => $token->id
        ]);
        // dd($customer);
        // $stripe = new \Stripe\StripeClient(env('STRIPE_SECRET'));

        $customer_id = $customer->id;
        // dd($customer_id)
        $product_id = "prod_MU5I90BQw4SGca";
        // prod_MTJsIJfYpPAOuL
        // dd($stripe);

        $price = $stripe->prices->create([
            'unit_amount' => intval($price),
            'currency' => 'usd',
            'recurring' => ['interval' => 'month'],
            'product' => $product_id,
        ]);

        $price_id = $price->id;
        // $price_id = "price_1Ll77dFqt2xqYqeLZoObKhhi";

        $subscription = $stripe->subscriptions->create([
            'customer' => $customer_id,
            'items' => [
                ['price' => $price_id],
            ],
            'metadata' => [
                'start_date' => '30-7-2021',
                'total_months' => '11',
                'end_date' => '30-5-2022'
            ],
            'trial_end' => $date,
        ]);
        // dd($subscription->id);
        // $sid = $subscription->id;
        // dd($sid);
        // $request()->session()->

        // dd($subscription->id);
        if ($subscription->status === "trialing") {

            // save the subscription detail to the database
            $sub = new SubscriptionModel();
            $sub->user_id = $uid;
            $sub->subscription_id = $subscription->id;
            $sub->package_id = $pid;
            $sub->status = $subscription->status;
            $sub->save();
            // session()->put('sid',$subscription->id);
            // dd($session);

            // update the doctor id in user table
            $user = AdminModel::find($uid);
            $user->doctor_id = $did;
            $user->update();

            $doctors = DoctorModel::find($did);
            return redirect('circle');
        }


        return back();
    }
    public function paypal(Request $req)
    {
        $provider = new PayPalClient;
        $provider->setApiCredentials(config('paypal'));
        $token = $provider->getAccessToken();
        $provider->setAccessToken($token);
        $provider->setCurrency('USD');
        //    $data =  json_decode('{
        //     "name": "Video Streaming Service",
        //     "description": "Video streaming service",
        //     "type": "SERVICE",
        //     "category": "SOFTWARE"
        //   }', true);
        //   $request_id = 'create-product-'.time();
        //   $product = $provider->createProduct($data, $request_id);
        // $p=$provider->addProduct();
        //   dd($p);
        //    complete subscription
        $response = $provider->addProduct('Demo Product', 'Demo Product', 'SERVICE', 'SOFTWARE')
            ->addPlanTrialPricing('DAY', 7)
            ->addMonthlyPlan('Demo Plan', 'Demo Plan', 100)
            ->setReturnAndCancelUrl('http://127.0.0.1:8000/circle', 'http://127.0.0.1:8000/payment')
            ->setupSubscription('Rizwan ali', 'john@example.com', '2022-12-10');

        // Through facade. No need to import namespaces
        // $provider = \PayPal::setProvider();
        // dd($response['links'][0]['href']);
        return redirect($response['links'][0]['href']);
    }

    public function circles()
    {
        $did = session()->get('did');
        // dd($did);
        $doctors = DoctorModel::find($did);
        // dd($doctors->doctorname->title);
        return view('client.circles', compact('doctors'));
    }
    public function welcome()
    {
        return view('client.welcom');
    }
}
