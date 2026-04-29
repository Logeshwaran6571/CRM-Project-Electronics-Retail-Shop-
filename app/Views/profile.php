<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="profile-container" style="max-width: 900px; margin: 0 auto; animation: fadeIn 0.5s ease-out;">
    <div class="card" style="background: white; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); overflow: hidden;">
        <div class="profile-header" style="background: linear-gradient(135deg, #6366f1 0%, #a855f7 100%); height: 150px; position: relative;">
        </div>
        
        <div class="profile-body" style="padding: 0 40px 40px 40px; margin-top: -60px;">
            <div class="profile-info-top" style="display: flex; align-items: flex-end; gap: 20px; margin-bottom: 30px;">
                <div class="profile-pic-wrapper" style="position: relative;">
                    <img id="profile-preview" src="<?= ($user['profile_pic'] ?? null) ? base_url('uploads/profiles/'.$user['profile_pic']) : 'https://ui-avatars.com/api/?name='.urlencode($user['name']).'&background=6366f1&color=fff&size=256' ?>" 
                         style="width: 140px; height: 140px; border-radius: 30px; border: 5px solid white; object-fit: cover; box-shadow: 0 5px 15px rgba(0,0,0,0.1);">
                    <label for="profile_upload" class="upload-btn" style="position: absolute; bottom: 5px; right: 5px; background: white; width: 35px; height: 35px; border-radius: 50%; display: flex; align-items: center; justify-content: center; cursor: pointer; box-shadow: 0 2px 10px rgba(0,0,0,0.2); transition: 0.3s;">
                        <i class="fas fa-camera" style="color: #6366f1;"></i>
                    </label>
                    <input type="file" id="profile_upload" style="display: none;" accept="image/*">
                </div>
                <div class="user-meta" style="padding-bottom: 10px;">
                    <h2 style="margin: 0; font-size: 1.8rem; font-weight: 800; color: #1e293b;"><?= $user['name'] ?></h2>
                    <p style="margin: 0; color: #64748b; font-weight: 500;"><?= ucfirst($user['role']) ?></p>
                </div>
            </div>

            <form id="profile-form" style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 25px;">
                <?= csrf_field() ?>
                <div class="form-group">
                    <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #475569;"><i class="fas fa-user" style="margin-right: 5px; color: #6366f1;"></i> Full Name</label>
                    <input type="text" name="name" value="<?= $user['name'] ?>" class="form-control" style="width: 100%; padding: 12px 15px; border: 2px solid #f1f5f9; border-radius: 12px; outline: none; transition: 0.3s;" onfocus="this.style.borderColor='#6366f1'" onblur="this.style.borderColor='#f1f5f9'" maxlength="20" oninput="this.value = this.value.replace(/[^a-zA-Z\s]/g, '');">
                </div>
                <div class="form-group">
                    <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #475569;"><i class="fas fa-envelope" style="margin-right: 5px; color: #6366f1;"></i> Email Address</label>
                    <input type="email" name="email" value="<?= $user['email'] ?>" class="form-control" style="width: 100%; padding: 12px 15px; border: 2px solid #f1f5f9; border-radius: 12px; outline: none; transition: 0.3s;" onfocus="this.style.borderColor='#6366f1'" onblur="this.style.borderColor='#f1f5f9'">
                </div>
                <div class="form-group">
                    <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #475569;"><i class="fas fa-phone" style="margin-right: 5px; color: #6366f1;"></i> Phone Number</label>
                    <input type="text" name="phone" value="<?= $user['phone'] ?? '' ?>" class="form-control" placeholder="e.g. 9876543210" style="width: 100%; padding: 12px 15px; border: 2px solid #f1f5f9; border-radius: 12px; outline: none; transition: 0.3s;" onfocus="this.style.borderColor='#6366f1'" onblur="this.style.borderColor='#f1f5f9'" maxlength="10" oninput="this.value = this.value.replace(/\D/g, '').substring(0, 10);">
                </div>
                <div class="form-group">
                    <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #475569;"><i class="fas fa-id-badge" style="margin-right: 5px; color: #6366f1;"></i> User Role</label>
                    <input type="text" value="<?= ucfirst($user['role']) ?>" class="form-control" readonly style="width: 100%; padding: 12px 15px; border: 2px solid #f1f5f9; border-radius: 12px; background: #f8fafc; color: #64748b; cursor: not-allowed;">
                </div>
                <div class="form-group" style="grid-column: span 2;">
                    <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #475569;"><i class="fas fa-info-circle" style="margin-right: 5px; color: #6366f1;"></i> Bio</label>
                    <textarea name="bio" rows="4" class="form-control" style="width: 100%; padding: 12px 15px; border: 2px solid #f1f5f9; border-radius: 12px; outline: none; transition: 0.3s; resize: none;" onfocus="this.style.borderColor='#6366f1'" onblur="this.style.borderColor='#f1f5f9'"><?= $user['bio'] ?? '' ?></textarea>
                </div>
                
                <input type="hidden" name="profile_pic_base64" id="profile_pic_base64">

                <div class="form-actions" style="grid-column: span 2; display: flex; justify-content: flex-end; margin-top: 10px;">
                    <button type="submit" id="save-btn" style="background: #6366f1; color: white; border: none; padding: 12px 30px; border-radius: 12px; font-weight: 700; cursor: pointer; display: flex; align-items: center; gap: 10px; transition: 0.3s; box-shadow: 0 4px 15px rgba(99, 102, 241, 0.3);">
                        <i class="fas fa-save"></i> Save Changes
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Cropper Modal -->
<div id="cropperModal" style="display:none; position: fixed; z-index: 9999; left: 0; top: 0; width: 100%; height: 100%; overflow: auto; background-color: rgba(15, 23, 42, 0.7); backdrop-filter: blur(8px);">
    <div style="background-color: #fefefe; margin: 5% auto; padding: 20px; border-radius: 20px; width: 500px; max-width: 90%; animation: slideDown 0.3s ease-out;">
        <h3 style="margin-top: 0; display: flex; justify-content: space-between; align-items: center;">
            Crop Profile Image
            <span class="close" style="cursor: pointer; font-size: 24px;">&times;</span>
        </h3>
        <div style="width: 100%; height: 400px; overflow: hidden; border-radius: 10px; background: #eee; margin-bottom: 20px;">
            <img id="image-to-crop" style="max-width: 100%;">
        </div>
        <div style="display: flex; justify-content: flex-end; gap: 10px;">
            <button type="button" class="btn-cancel" style="background: #f1f5f9; border: none; padding: 10px 20px; border-radius: 10px; cursor: pointer;">Cancel</button>
            <button type="button" id="crop-btn" style="background: #6366f1; color: white; border: none; padding: 10px 20px; border-radius: 10px; cursor: pointer; font-weight: 600;">Crop & Apply</button>
        </div>
    </div>
</div>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.css">
<style>
@keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
@keyframes slideDown { from { opacity: 0; transform: translateY(-30px); } to { opacity: 1; transform: translateY(0); } }

.upload-btn:hover { transform: scale(1.1); }
#save-btn:hover { background: #4f46e5; transform: translateY(-2px); box-shadow: 0 6px 20px rgba(99, 102, 241, 0.4); }
#save-btn:active { transform: translateY(0); }
</style>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.js"></script>
<script>
$(document).ready(function() {
    let cropper;
    const imageToCrop = document.getElementById('image-to-crop');
    const cropperModal = $('#cropperModal');

    // File input change
    $('#profile_upload').on('change', function(e) {
        const files = e.target.files;
        if (files && files.length > 0) {
            const reader = new FileReader();
            reader.onload = function(event) {
                imageToCrop.src = event.target.result;
                cropperModal.show();
                
                if (cropper) {
                    cropper.destroy();
                }
                
                cropper = new Cropper(imageToCrop, {
                    aspectRatio: 1,
                    viewMode: 2,
                    guides: true,
                    background: false,
                    autoCropArea: 1,
                    zoomable: true
                });
            };
            reader.readAsDataURL(files[0]);
        }
    });

    // Close Modal
    $('.close, .btn-cancel').on('click', function() {
        cropperModal.hide();
        $('#profile_upload').val('');
    });

    // Crop Button
    $('#crop-btn').on('click', function() {
        if (!cropper) return;
        
        const canvas = cropper.getCroppedCanvas({
            width: 400,
            height: 400
        });
        
        const base64Image = canvas.toDataURL('image/jpeg');
        $('#profile-preview').attr('src', base64Image);
        $('#profile_pic_base64').val(base64Image);
        cropperModal.hide();
    });

    // Form Submit
    $('#profile-form').on('submit', function(e) {
        e.preventDefault();
        
        Swal.fire({
            title: 'Save Profile Changes?',
            text: 'Are you sure you want to update your profile information?',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#6366f1',
            cancelButtonColor: '#94a3b8',
            confirmButtonText: 'Yes, save changes'
        }).then((result) => {
            if (result.isConfirmed) {
                const btn = $('#save-btn');
                const originalText = btn.html();
                
                btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Saving...');
                
                let formData = $(this).serializeArray();
                formData.push({name: "<?= csrf_token() ?>", value: "<?= csrf_hash() ?>"});

                $.ajax({
                    url: '<?= base_url('profile/update') ?>',
                    method: 'POST',
                    data: formData,
                    dataType: 'json',
                    success: function(response) {
                        if (response.status === 'success') {
                            Toast.fire({ icon: 'success', title: response.message }).then(() => location.reload());
                        } else {
                            let errorMsg = response.message || 'Validation failed';
                            if (response.errors) {
                                errorMsg += '\n' + Object.values(response.errors).join('\n');
                            }
                            Swal.fire({ icon: 'error', title: 'Oops...', text: errorMsg });
                        }
                    },
                    error: function(xhr) {
                        console.error(xhr.responseText);
                        Swal.fire({ icon: 'error', title: 'System Error', text: 'Server returned: ' + xhr.status + ' ' + xhr.statusText });
                    },
                    complete: function() {
                        btn.prop('disabled', false).html(originalText);
                    }
                });
            }
        });
    });
});
</script>
<?= $this->endSection() ?>
