document.getElementById('image').addEventListener('change', function(event) {
    const file = event.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            const previewImg = document.getElementById('previewImg');
            previewImg.src = e.target.result;
        };
        reader.readAsDataURL(file);
    }
});

$(function() {
  $("form[name='editRoomDetailsForm']").validate({
   
    rules: {         
      altName         : "required",
      cost            : "required",
      title           : "required",
      beds            : "required",
      area            : "required",
      breakfast       : "required",
    },

    messages: {         
      altName         : "Please Enter Title",
      cost            : "Please Enter Title",
      title           : "Please Enter Title",
      beds            : "Please Enter Title",
      area            : "Please Enter Title",
      breakfast       : "Please Enter Title",
    },
    
    submitHandler: function(form) {
      
      let formdata = new FormData();
      let x = $('#editRoomDetailsForm').serializeArray();
      $.each(x, function(i, field){
        formdata.append(field.name,field.value);
      });
      formdata.append('action' , 'update');  

      let image = $('#image')[0].files;

      if (image.length > 0){
        formdata.append('image', image[0]);
      }      
     
      $.ajax({
        type: "POST",
        url: "actions/roomdetails",
        enctype: 'multipart/form-data',
        processData: false,
        contentType: false,
        cache: false,
        data: formdata,
        success: function (data) {
          if (data.trim() == 'true'){
            toastr.success('Updated Successfully...!');
            setTimeout(function (){
              location.href = "manageRoomDetails";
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