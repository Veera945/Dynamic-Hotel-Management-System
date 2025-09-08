document.getElementById("image1").addEventListener("change", function(event) {
    const file = event.target.files[0];
    const preview = document.getElementById("previewImg1");
    const errorMessage = document.getElementById("error-message1");

    if (file) {
        const validImageTypes = ['image/jpeg', 'image/png', 'image/jpg'];

        if (validImageTypes.includes(file.type)) {
            const reader = new FileReader();
            reader.onload = function(e) {
                preview.src = e.target.result;
                preview.style.display = 'block';
            };
            reader.readAsDataURL(file);
            errorMessage.style.display = 'none';
        } else {
            event.target.value = '';
            preview.style.display = 'none';
            errorMessage.style.display = 'block';
        }
    }
});


document.getElementById("image2").addEventListener("change", function(event) {
    const file = event.target.files[0];
    const preview = document.getElementById("previewImg2");
    const errorMessage = document.getElementById("error-message2");

    if (file) {
        const validImageTypes = ['image/jpeg', 'image/png', 'image/jpg'];

        if (validImageTypes.includes(file.type)) {
            const reader = new FileReader();
            reader.onload = function(e) {
                preview.src = e.target.result;
                preview.style.display = 'block';
            };
            reader.readAsDataURL(file);
            errorMessage.style.display = 'none';
        } else {
            event.target.value = '';
            preview.style.display = 'none';
            errorMessage.style.display = 'block';
        }
    }
});

document.getElementById("image3").addEventListener("change", function(event) {
    const file = event.target.files[0];
    const preview = document.getElementById("previewImg3");
    const errorMessage = document.getElementById("error-message3");

    if (file) {
        const validImageTypes = ['image/jpeg', 'image/png', 'image/jpg'];

        if (validImageTypes.includes(file.type)) {
            const reader = new FileReader();
            reader.onload = function(e) {
                preview.src = e.target.result;
                preview.style.display = 'block';
            };
            reader.readAsDataURL(file);
            errorMessage.style.display = 'none';
        } else {
            event.target.value = '';
            preview.style.display = 'none';
            errorMessage.style.display = 'block';
        }
    }
});


$(function() {
  $("form[name='editGalleryImagesForm']").validate({
   
    rules: { 
      altName1      : "required",   
      altName2      : "required",
      altName3      : "required", 

    },

    messages: {          
      altName1      : "Please Enter altName1",   
      altName2      : "Please Enter altName2",
      altName3      : "Please Enter altName2", 

    },
    
    submitHandler: function(form) {
      
      let formdata = new FormData();
      let x = $('#editGalleryImagesForm').serializeArray();
      $.each(x, function(i, field){
        formdata.append(field.name,field.value);
      });

      let image = $('#image1')[0].files;
      if (image.length > 0){
        formdata.append('image1', image[0]);
      }

      let image2 = $('#image2')[0].files;

      if (image2.length > 0){
        formdata.append('image2', image2[0]);
      }

      let image3 = $('#image3')[0].files;

      if (image3.length > 0){
        formdata.append('image3', image3[0]);
      }
      
      formdata.append('action' , 'update');       
      $.ajax({
        type: "POST",
        url: "actions/galleryimages",
        enctype: 'multipart/form-data',
        processData: false,
        contentType: false,
        cache: false,
        data: formdata,
        success: function (data) {
          if (data.trim() == 'true'){
            toastr.success('Updated Successfully...!');
            setTimeout(function (){
              location.href = "manageGalleryImages";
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