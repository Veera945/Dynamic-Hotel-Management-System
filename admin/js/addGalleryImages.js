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
  $("form[name='addGalleryImagesForm']").validate({
   
    rules: { 
      image1        : "required",
      image2        : "required",
      image3        : "required",
      altName1      : "required", 
      altName2      : "required",   
      altName3      : "required",
      
    },

    messages: { 
      image1        : "Please Choose Image1",   
      image2        : "Please Choose Image2",  
      image3        : "Please Choose Image3",       
      altName1      : "Please Enter alt name1", 
      altName2      : "Please Enter alt name2", 
      altName3      : "Please Enter alt name3", 

    },
    
    submitHandler: function(form) {

      let formdata = new FormData();
      let x = $('#addGalleryImagesForm').serializeArray();
      $.each(x, function(i, field){
        formdata.append(field.name,field.value);
      });
      formdata.append('action' , 'save');

      let image1 = $('#image1')[0].files;

      if (image1.length > 0){
        formdata.append('image1', image1[0]);
      }

      let image2 = $('#image2')[0].files;

      if (image2.length > 0){
        formdata.append('image2', image2[0]);
      }

      let image3 = $('#image3')[0].files;

      if (image3.length > 0){
        formdata.append('image3', image3[0]);
      }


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
            toastr.success('Saved Successfully...!');
            setTimeout(function (){
              location.href = "manageGalleryImages";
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