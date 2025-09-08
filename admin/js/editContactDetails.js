$(function() {
  $("form[name='editContactDetailsForm']").validate({
   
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
      let x = $('#editContactDetailsForm').serializeArray();
      $.each(x, function(i, field){
        formdata.append(field.name,field.value);
      });
      formdata.append('action' , 'update');       
     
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
            toastr.success('Updated Successfully...!');
            setTimeout(function (){
              location.href = "manageContactDetails";
            },1000);
          }
          else{
            toastr.error('Data not Updated..!');
          }
        }
      });
    }
  });
}); 