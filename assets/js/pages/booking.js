$(document).ready(function(){
    toastr.options = {
		"closeButton": false,
		"debug": false,
		"newestOnTop": false,
		"progressBar": false,
		"positionClass": "toast-bottom-center",
		"preventDuplicates": false,
		"onclick": null,
		"showDuration": "300",
		"hideDuration": "1000",
		"timeOut": "5000",
		"extendedTimeOut": "1000",
		"showEasing": "swing",
		"hideEasing": "linear",
		"showMethod": "fadeIn",
		"hideMethod": "fadeOut"
    }
    $('body').on('click', '#booking_form_submit', function(){
        var _formData = new FormData($('#booking_form').get(0));
        $.ajax({
            type: 'POST',
            async: false,
            processData: false,
            cache: false,
            contentType: false,
            data: _formData,
            dataType: 'json',
            success: function(resp){
                if(resp.flag == 0){
                    $.each(resp.errors, (element, val) => {
                        toastr["error"](val)
                    });
                }
                else{
                    toastr["success"]("Your appointment has been scheduled, thank you.")
                }
            }
        })
    });
});