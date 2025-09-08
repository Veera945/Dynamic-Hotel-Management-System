
$(function() {
  $("form[name='editServiceForm']").validate({
   
    rules: {         
      title         : "required",
      para          : "required",
    },

    messages: {         
      title         : "Please Enter Title",
      para          : "Please Enter Description",
    },
    
    submitHandler: function(form) {
      
      let formdata = new FormData();
      let x = $('#editServiceForm').serializeArray();
      $.each(x, function(i, field){
        formdata.append(field.name,field.value);
      });
      formdata.append('action' , 'update');  
     
     
      $.ajax({
        type: "POST",
        url: "actions/aboutservice",
        enctype: 'multipart/form-data',
        processData: false,
        contentType: false,
        cache: false,
        data: formdata,
        success: function (data) {
          if (data.trim() == 'true'){
            toastr.success('Updated Successfully...!');
            setTimeout(function (){
              location.href = "manageAboutService";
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