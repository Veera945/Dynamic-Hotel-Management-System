$(function() {
  $("form[name='addContactDetailsForm']").validate({
   
    rules: {         
      address1         : "required",
      address2         : "required",
      contact          : "required",
      map              : "required",
    },

    messages: {         
      address1         : "Please Enter address1",
      address2         : "Please Enter address2",
      contact          : "Please Enter contact number",
      map              : "Please Enter url",

    },
    
    submitHandler: function(form) {

      let formdata = new FormData();
      let x = $('#addContactDetailsForm').serializeArray();
      $.each(x, function(i, field){
        formdata.append(field.name,field.value);
      });
      formdata.append('action' , 'save');
        
      $.ajax({
        type: "POST",
        url: "actions/contactdetails",
        enctype: 'multipart/form-data',
        processData: false,
        contentType: false,
        cache: false,
        data: formdata,
        success: function (data) {
          if (data.trim() == 'true'){
            toastr.success('Saved Successfully...!');
            setTimeout(function (){
              location.href = "manageContactDetails";
            },1000);
          }
          else{
            toastr.error('Data not Saved. Please Try Later');
          }
        }
      });
    }
  });
}); 