<link rel="stylesheet" href="{{ asset('admin_assets/vendor/cropperjs/cropper.min.css') }}">
<style>
    #cropperModal .cropper-img-container {
        position: relative;
        width: 100%;
        height: 280px;
        max-height: 60vh;
        overflow: hidden;
        background-color: #f0f0f0;
    }
    #cropperModal .cropper-img-container > img {
        display: block;
        max-width: 100%;
        opacity: 1;
        position: static;
        width: auto;
        height: auto;
        object-fit: contain;
        inset: auto;
    }
</style>

<div class="modal fade" id="cropperModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-md">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Crop Image</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center">
                <div class="cropper-img-container">
                    <img id="cropper-image" alt="" src="">
                </div>
                <div class="mt-2">
                    <button type="button" class="btn btn-light btn-sm" id="rotateLeft"><i class="ri-arrow-go-back-line"></i></button>
                    <button type="button" class="btn btn-light btn-sm" id="rotateRight"><i class="ri-arrow-go-forward-line"></i></button>
                    <button type="button" class="btn btn-light btn-sm" id="flipHorizontal"><i class="ri-arrow-left-right-line"></i></button>
                    <button type="button" class="btn btn-light btn-sm" id="flipVertical"><i class="ri-arrow-up-down-line"></i></button>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger btn-sm" id="cropImage">Crop</button>
            </div>
        </div>
    </div>
</div>

<script src="{{ asset('admin_assets/vendor/cropperjs/cropper.min.js') }}"></script>
<script>
    $(document).ready(function () {
        if (typeof jQuery === 'undefined' || !$('#image-input').length) {
            return;
        }

        let cropper;
        let selectedFile;
        const cropperModalEl = document.getElementById('cropperModal');

        function showCropperModal() {
            if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
                bootstrap.Modal.getOrCreateInstance(cropperModalEl).show();
            } else {
                $(cropperModalEl).modal('show');
            }
        }

        function hideCropperModal() {
            if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
                bootstrap.Modal.getOrCreateInstance(cropperModalEl).hide();
            } else {
                $(cropperModalEl).modal('hide');
            }
        }

        function updateCropperPreview(url) {
            $("#image-preview").removeClass("d-none").attr("src", url);
            $("#image-dropzone i, #image-dropzone p").hide();
        }

        function resetCropperPreview() {
            $("#image-preview").addClass("d-none").attr("src", "");
            $("#image-dropzone i, #image-dropzone p").show();
        }

        $("#image-dropzone").click(function () {
            $("#image-input").click();
        });

        $("#image-dropzone").on("dragover", function (e) {
            e.preventDefault();
            $(this).addClass("border-primary");
        }).on("dragleave", function () {
            $(this).removeClass("border-primary");
        }).on("drop", function (e) {
            e.preventDefault();
            $(this).removeClass("border-primary");
            let files = e.originalEvent.dataTransfer.files;
            if (files.length > 0) {
                $("#image-input")[0].files = files;
                handleFileSelect(files[0]);
            }
        });

        function handleFileSelect(file) {
            if (!file) return;

            selectedFile = file;
            let reader = new FileReader();
            reader.onload = function (e) {
                $("#cropper-image").attr("src", e.target.result);
                showCropperModal();
            };
            reader.readAsDataURL(file);
        }

        $("#cropperModal").on("shown.bs.modal", function () {
            let image = document.getElementById("cropper-image");
            if (cropper) cropper.destroy();
            cropper = new Cropper(image, {
                aspectRatio: 1,
                viewMode: 1,
                autoCropArea: 1,
                responsive: true,
            });
        });

        $("#rotateLeft").click(() => cropper && cropper.rotate(-90));
        $("#rotateRight").click(() => cropper && cropper.rotate(90));
        $("#flipHorizontal").click(() => {
            if (!cropper) return;
            cropper.scaleX(-(cropper.getData().scaleX || 1));
        });
        $("#flipVertical").click(() => {
            if (!cropper) return;
            cropper.scaleY(-(cropper.getData().scaleY || 1));
        });

        $("#image-input").off("change").on("change", function (event) {
            let files = event.target.files;
            if (files && files.length > 0) {
                handleFileSelect(files[0]);
            }
        });

        $("#cropImage").click(function () {
            if (cropper) {
                cropper.getCroppedCanvas().toBlob(function (blob) {
                    let croppedFile = new File([blob], selectedFile.name, { type: "image/jpeg" });

                    let dataTransfer = new DataTransfer();
                    dataTransfer.items.add(croppedFile);
                    $("#image-input")[0].files = dataTransfer.files;

                    let objectURL = URL.createObjectURL(croppedFile);
                    updateCropperPreview(objectURL);

                    hideCropperModal();
                }, "image/jpeg");
            }
        });

        $("#cropperModal").on("hidden.bs.modal", function () {
            if (cropper) {
                cropper.destroy();
                cropper = null;
            }
        });

        $("#image-dropzone").dblclick(function () {
            resetCropperPreview();
            $("#image-input").val("");
        });
    });
</script>
