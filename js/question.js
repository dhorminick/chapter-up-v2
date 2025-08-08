$(document).ready(function () {
    // $('input[type=radio]').change(function() {
    //     $('input[type=radio]:checked').not(this).prop('checked', false);
    // });



    window.addEventListener('load', function() {
        $('#divorce').change(function () {
            // $(location).attr('href', '{{ route(index.divorce) }}');

            //window.location.href = "{{ route('index.divorce')}}";
            window.location.replace("/divorce");


        });

        $('#toxic').change(function () {
            //window.location.href = "{ url(/toxic) }"
            window.location.replace("/toxic");

        });

        $('#grief').change(function () {
            //window.location.href = "{ url(/grief) }"
            window.location.replace("/grief");

        });

        $('#addiction').change(function () {
            //window.location.href = "{ url(/addiction) }"
            window.location.replace("/addiction");
        });
    });

});



function onClick() {
    const question = [];

    document.getElementById('submit_button').addEventListener("click", function () {
        let rChecked = document.querySelector('[name]:checked').value;
        alert(rChecked);

        if(rChecked != null) {
            question.push(rChecked.value)
        }

        console.log(question);
    })
}

