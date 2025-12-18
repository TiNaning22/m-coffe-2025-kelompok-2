<!-- Modal Tambah Staff -->
<div id="modalTambahStaff" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden items-center justify-center" onclick="closeModalTambahStaff()">
  <div class="bg-white w-full max-w-2xl rounded-xl shadow-lg max-h-screen flex flex-col" onclick="event.stopPropagation()">
    
    <!-- Header -->
    <div class="p-6 border-b">
      <h2 class="text-xl font-semibold text-gray-800">Tambah Staff Baru</h2>
      <p class="text-sm text-gray-500">Tambahkan staff baru dengan mengisi detail di bawah ini.</p>
    </div>

    <!-- Scrollable Content -->
    <div class="overflow-y-auto p-6 space-y-6 flex-1">
      <div class="space-y-4">
        
        <!-- Nama Staff -->
        <div>
          <label class="block font-medium mb-1 text-gray-700">Nama <span class="text-red-500">*</span></label>
          <input type="text" id="namaStaff" class="w-full border border-gray-300 rounded-lg px-4 py-2 text-sm focus:ring-1 focus:ring-[#3b6b0d] focus:border-[#3b6b0d] outline-none transition duration-200" placeholder="Nama staff" required>
          <p id="errorNamaStaff" class="text-red-500 text-xs mt-1 hidden">Nama staff wajib diisi</p>
        </div>

        <!-- Email Staff -->
        <div>
          <label class="block font-medium mb-1 text-gray-700">Email <span class="text-red-500">*</span></label>
          <input type="email" id="emailStaff" class="w-full border border-gray-300 rounded-lg px-4 py-2 text-sm focus:ring-1 focus:ring-[#3b6b0d] focus:border-[#3b6b0d] outline-none transition duration-200" placeholder="Email staff" required>
          <p id="errorEmailStaff" class="text-red-500 text-xs mt-1 hidden">Email wajib diisi dan valid</p>
        </div>

        <!-- Password -->
        <div>
          <label class="block font-medium mb-1 text-gray-700">Password <span class="text-red-500">*</span></label>
          <input type="password" id="passwordStaff" class="w-full border border-gray-300 rounded-lg px-4 py-2 text-sm focus:ring-1 focus:ring-[#3b6b0d] focus:border-[#3b6b0d] outline-none transition duration-200" placeholder="Password" required>
          <p id="errorPasswordStaff" class="text-red-500 text-xs mt-1 hidden">Password wajib diisi (min. 8 karakter)</p>
        </div>

        <!-- Peran -->
        <div>
          <label class="block font-medium mb-1 text-gray-700">Peran <span class="text-red-500">*</span></label>
          <select id="peranStaff" class="w-full border border-gray-300 rounded-lg px-4 py-2 text-sm focus:ring-1 focus:ring-[#3b6b0d] focus:border-[#3b6b0d] outline-none transition duration-200" required>
            <option value="" disabled selected>Pilih peran</option>
            <option value="kasir">Kasir</option>
            <option value="supervisor">Supervisor</option>
            <option value="admin">Admin</option>
            <option value="manajer">Manajer</option>
          </select>
          <p id="errorPeranStaff" class="text-red-500 text-xs mt-1 hidden">Peran wajib dipilih</p>
        </div>

        <!-- Shift -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
          <div>
            <label class="block font-medium mb-1 text-gray-700">Waktu Mulai <span class="text-red-500">*</span></label>
            <input type="time" id="waktuMulai" class="w-full border border-gray-300 rounded-lg px-4 py-2 text-sm focus:ring-1 focus:ring-[#3b6b0d] focus:border-[#3b6b0d] outline-none transition duration-200" required>
            <p id="errorWaktuMulai" class="text-red-500 text-xs mt-1 hidden">Waktu mulai wajib diisi</p>
          </div>
          <div>
            <label class="block font-medium mb-1 text-gray-700">Waktu Selesai <span class="text-red-500">*</span></label>
            <input type="time" id="waktuSelesai" class="w-full border border-gray-300 rounded-lg px-4 py-2 text-sm focus:ring-1 focus:ring-[#3b6b0d] focus:border-[#3b6b0d] outline-none transition duration-200" required>
            <p id="errorWaktuSelesai" class="text-red-500 text-xs mt-1 hidden">Waktu selesai wajib diisi</p>
          </div>
        </div>

        <!-- Outlet -->
        <div>
          <label class="block font-medium mb-1 text-gray-700">Outlet <span class="text-red-500">*</span></label>
          <select id="outletStaff" data-url="{{ url('/api/outlets') }}" class="w-full border border-gray-300 rounded-lg px-4 py-2 text-sm focus:ring-1 focus:ring-[#3b6b0d] focus:border-[#3b6b0d] outline-none transition duration-200" required>
            <option value="" disabled selected>Memuat outlet...</option>
          </select>
          <p id="errorOutletStaff" class="text-red-500 text-xs mt-1 hidden">Outlet wajib dipilih</p>
        </div>

        <!-- Face ID Registration (Wajib) -->
        <div class="border-t pt-6 mt-6">
          <div class="flex items-center justify-between mb-4">
            <div>
              <label class="block font-medium mb-1 text-gray-700">Registrasi Wajah untuk Face ID <span class="text-red-500">*</span></label>
              <p class="text-sm text-gray-500">Scan wajah staff untuk login dengan Face ID (Wajib diisi)</p>
            </div>
            <div class="flex items-center">
              <span id="faceRegistrationStatus" class="text-xs px-2 py-1 rounded-full bg-gray-100 text-gray-600">Belum direkam</span>
            </div>
          </div>

          <!-- Face Capture Area -->
          <div id="faceCaptureSection" class="space-y-4">
            <div class="bg-gray-50 rounded-lg p-4 border-2 border-dashed border-gray-300">
              <div class="text-center">
                <!-- Camera Preview -->
                <div class="relative mx-auto w-full max-w-xs h-48 bg-black rounded-lg overflow-hidden mb-4">
                  <video id="facePreview" class="w-full h-full object-cover" autoplay playsinline></video>
                  <canvas id="faceCanvas" class="hidden"></canvas>
                  <div id="faceScanningOverlay" class="absolute inset-0 bg-gradient-to-b from-green-500/20 to-transparent animate-pulse hidden"></div>
                </div>

                <!-- Capture Controls -->
                <div class="flex justify-center space-x-3">
                  <button type="button" id="btnStartCamera" class="px-4 py-2 bg-[#3b6b0d] text-white rounded-lg hover:bg-[#335e0c] transition-colors flex items-center gap-2">
                    <i data-lucide="camera" class="w-4 h-4"></i>
                    <span>Mulai Kamera</span>
                  </button>
                  <button type="button" id="btnCaptureFace" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors flex items-center gap-2 hidden">
                    <i data-lucide="aperture" class="w-4 h-4"></i>
                    <span>Ambil Foto</span>
                  </button>
                  <button type="button" id="btnRetryCapture" class="px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition-colors flex items-center gap-2 hidden">
                    <i data-lucide="refresh-ccw" class="w-4 h-4"></i>
                    <span>Ulangi</span>
                  </button>
                </div>

                <!-- Status Message -->
                <div id="faceCaptureStatus" class="mt-3 text-sm">
                  <p class="text-gray-600">Klik "Mulai Kamera" untuk memulai registrasi wajah</p>
                  <p id="errorFaceCapture" class="text-red-500 text-xs mt-1 hidden">Wajah harus direkam untuk Face ID</p>
                </div>
              </div>
            </div>

            <!-- Captured Face Preview -->
            <div id="capturedFacePreview" class="hidden">
              <div class="flex items-center justify-between p-3 bg-green-50 rounded-lg border border-green-200">
                <div class="flex items-center space-x-3">
                  <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                    <i data-lucide="check-circle" class="w-6 h-6 text-green-600"></i>
                  </div>
                  <div>
                    <p class="font-medium text-green-800">Wajah berhasil direkam</p>
                    <p class="text-xs text-green-600">Wajah staff sudah siap untuk Face ID login</p>
                  </div>
                </div>
                <button type="button" id="btnRemoveFace" class="text-red-600 hover:text-red-700">
                  <i data-lucide="trash-2" class="w-4 h-4"></i>
                </button>
              </div>
            </div>
          </div>
        </div>

      </div>
    </div>

    <!-- Footer -->
    <div class="p-6 border-t flex justify-end gap-3">
      <button id="btnBatalModalTambahStaff" class="px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors text-gray-700">Batal</button>
      <button id="btnTambahStaff" class="px-4 py-2 bg-[#3b6b0d] text-white rounded-lg hover:bg-[#335e0c] transition-colors flex items-center gap-2">
        <i data-lucide="user-plus" class="w-4 h-4"></i>
        <span>Simpan Staff</span>
      </button>
    </div>

  </div>
</div>

<script>
// Face ID Registration Functionality
let faceStream = null;
let capturedFaceData = null;

document.addEventListener('DOMContentLoaded', function() {
    // Face ID Elements
    const startCameraBtn = document.getElementById('btnStartCamera');
    const captureFaceBtn = document.getElementById('btnCaptureFace');
    const retryCaptureBtn = document.getElementById('btnRetryCapture');
    const removeFaceBtn = document.getElementById('btnRemoveFace');
    const facePreview = document.getElementById('facePreview');
    const faceCanvas = document.getElementById('faceCanvas');
    const faceScanningOverlay = document.getElementById('faceScanningOverlay');
    const faceCaptureStatus = document.getElementById('faceCaptureStatus');
    const capturedFacePreview = document.getElementById('capturedFacePreview');
    const faceRegistrationStatus = document.getElementById('faceRegistrationStatus');
    const errorFaceCapture = document.getElementById('errorFaceCapture');

    // Start Camera
    startCameraBtn.addEventListener('click', async function() {
        try {
            faceStream = await navigator.mediaDevices.getUserMedia({ 
                video: { 
                    width: 640, 
                    height: 480,
                    facingMode: 'user'
                } 
            });
            
            facePreview.srcObject = faceStream;
            startCameraBtn.classList.add('hidden');
            captureFaceBtn.classList.remove('hidden');
            faceCaptureStatus.innerHTML = '<p class="text-green-600">Posisikan wajah di dalam frame dan klik "Ambil Foto"</p>';
            
        } catch (error) {
            console.error('Error accessing camera:', error);
            faceCaptureStatus.innerHTML = '<p class="text-red-600">Tidak dapat mengakses kamera. Pastikan izin kamera sudah diberikan.</p>';
        }
    });

    // Capture Face
    captureFaceBtn.addEventListener('click', function() {
        // Show scanning animation
        faceScanningOverlay.classList.remove('hidden');
        faceCaptureStatus.innerHTML = '<p class="text-blue-600">Menganalisis wajah...</p>';

        // Capture frame
        const context = faceCanvas.getContext('2d');
        faceCanvas.width = facePreview.videoWidth;
        faceCanvas.height = facePreview.videoHeight;
        context.drawImage(facePreview, 0, 0, faceCanvas.width, faceCanvas.height);

        // Simulate face detection (2 seconds)
        setTimeout(() => {
            faceScanningOverlay.classList.add('hidden');
            
            // Convert canvas to blob
            faceCanvas.toBlob(function(blob) {
                capturedFaceData = blob;
                
                // Show success state
                captureFaceBtn.classList.add('hidden');
                retryCaptureBtn.classList.remove('hidden');
                capturedFacePreview.classList.remove('hidden');
                faceRegistrationStatus.textContent = 'Telah direkam';
                faceRegistrationStatus.className = 'text-xs px-2 py-1 rounded-full bg-green-100 text-green-600';
                faceCaptureStatus.innerHTML = '<p class="text-green-600">Wajah berhasil direkam dan siap digunakan untuk Face ID login</p>';
                errorFaceCapture.classList.add('hidden');
                
                // Stop camera
                if (faceStream) {
                    faceStream.getTracks().forEach(track => track.stop());
                }
            }, 'image/jpeg', 0.8);
        }, 2000);
    });

    // Retry Capture
    retryCaptureBtn.addEventListener('click', function() {
        capturedFaceData = null;
        retryCaptureBtn.classList.add('hidden');
        capturedFacePreview.classList.add('hidden');
        startCameraBtn.classList.remove('hidden');
        faceRegistrationStatus.textContent = 'Belum direkam';
        faceRegistrationStatus.className = 'text-xs px-2 py-1 rounded-full bg-gray-100 text-gray-600';
        faceCaptureStatus.innerHTML = '<p class="text-gray-600">Klik "Mulai Kamera" untuk memulai registrasi wajah</p>';
        
        // Restart camera
        if (faceStream) {
            faceStream.getTracks().forEach(track => track.stop());
            startCameraBtn.click();
        }
    });

    // Remove Face
    removeFaceBtn.addEventListener('click', function() {
        capturedFaceData = null;
        capturedFacePreview.classList.add('hidden');
        startCameraBtn.classList.remove('hidden');
        faceRegistrationStatus.textContent = 'Belum direkam';
        faceRegistrationStatus.className = 'text-xs px-2 py-1 rounded-full bg-gray-100 text-gray-600';
        faceCaptureStatus.innerHTML = '<p class="text-gray-600">Klik "Mulai Kamera" untuk memulai registrasi wajah</p>';
    });

    // Clean up camera when modal closes
    document.getElementById('btnBatalModalTambahStaff').addEventListener('click', function() {
        if (faceStream) {
            faceStream.getTracks().forEach(track => track.stop());
        }
    });

    // Form Submission
    // document.getElementById('btnTambahStaff').addEventListener('click', async function() {
    //     // Validate form
    //     if (!validateForm()) {
    //         return;
    //     }

    //     // Validate shift times
    //     const waktuMulai = document.getElementById('waktuMulai').value;
    //     const waktuSelesai = document.getElementById('waktuSelesai').value;
    //     if (waktuMulai && waktuSelesai && waktuMulai >= waktuSelesai) {
    //         document.getElementById('errorWaktuSelesai').textContent = 'Waktu selesai harus lebih besar dari waktu mulai';
    //         document.getElementById('errorWaktuSelesai').classList.remove('hidden');
    //         return;
    //     }

    //     // Validate face capture
    //     if (!capturedFaceData) {
    //         errorFaceCapture.classList.remove('hidden');
    //         return;
    //     }

    //     try {
    //         // Show loading state
    //         const btn = this;
    //         const originalText = btn.innerHTML;
    //         btn.innerHTML = '<i data-lucide="loader-2" class="w-4 h-4 animate-spin"></i><span>Menyimpan...</span>';
    //         btn.disabled = true;

    //         // Convert face data to base64
    //         const base64FaceData = await blobToBase64(capturedFaceData);
            
    //         // Prepare data to send
    //         const staffData = {
    //             name: document.getElementById('namaStaff').value.trim(),
    //             email: document.getElementById('emailStaff').value.trim(),
    //             password: document.getElementById('passwordStaff').value,
    //             role: document.getElementById('peranStaff').value,
    //             start_time: waktuMulai,
    //             end_time: waktuSelesai,
    //             outlet_id: document.getElementById('outletStaff').value,
    //             face_image: base64FaceData // Send face image as base64
    //         };

    //         console.log('Sending staff data:', {
    //             ...staffData,
    //             face_image: base64FaceData.substring(0, 100) + '...' // Truncate for logging
    //         });

    //         // Send to backend to create staff with face data
    //         const response = await fetch('/api/user/register', {
    //             method: 'POST',
    //             headers: {
    //                 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
    //                 'Content-Type': 'application/json',
    //                 'Accept': 'application/json'
    //             },
    //             body: JSON.stringify(staffData)
    //         });

    //         const data = await response.json();
    //         console.log('Response from server:', data);

    //         if (response.ok && data.success) {
    //             // Success
    //             showNotification('success', 'Staff berhasil ditambahkan dengan Face ID!');
    //             closeModalTambahStaff();
                
    //             // Optionally reload or update staff list
    //             if (window.refreshStaffList) {
    //                 window.refreshStaffList();
    //             } else {
    //                 // Simple reload if function not available
    //                 setTimeout(() => {
    //                     window.location.reload();
    //                 }, 1000);
    //             }
    //         } else {
    //             // Error
    //             showNotification('error', data.message || 'Gagal menambahkan staff');
    //             // Show validation errors if any
    //             if (data.errors) {
    //                 for (const [field, errors] of Object.entries(data.errors)) {
    //                     const errorElement = document.getElementById(`error${field.charAt(0).toUpperCase() + field.slice(1)}`);
    //                     if (errorElement) {
    //                         errorElement.textContent = errors[0];
    //                         errorElement.classList.remove('hidden');
    //                     }
    //                 }
    //             }
    //         }

    //     } catch (error) {
    //         console.error('Error adding staff:', error);
    //         showNotification('error', 'Terjadi kesalahan saat menambahkan staff: ' + error.message);
    //     } finally {
    //         // Reset button state
    //         btn.innerHTML = originalText;
    //         btn.disabled = false;
    //         if (window.lucide && window.lucide.createIcons) {
    //             window.lucide.createIcons();
    //         }
    //     }
    // });
});

// Helper function to convert blob to base64
function blobToBase64(blob) {
    return new Promise((resolve, reject) => {
        const reader = new FileReader();
        reader.onloadend = () => resolve(reader.result);
        reader.onerror = reject;
        reader.readAsDataURL(blob);
    });
}

// Form validation function
function validateForm() {
    let isValid = true;
    
    const requiredFields = [
        'namaStaff', 'emailStaff', 'passwordStaff', 
        'peranStaff', 'waktuMulai', 'waktuSelesai', 'outletStaff'
    ];
    
    // Email validation regex
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    const emailField = document.getElementById('emailStaff');
    const emailError = document.getElementById('errorEmailStaff');
    if (emailField.value && !emailRegex.test(emailField.value)) {
        emailError.textContent = 'Format email tidak valid';
        emailError.classList.remove('hidden');
        isValid = false;
    }
    
    // Password validation
    const passwordField = document.getElementById('passwordStaff');
    const passwordError = document.getElementById('errorPasswordStaff');
    if (passwordField.value && passwordField.value.length < 8) {
        passwordError.textContent = 'Password minimal 8 karakter';
        passwordError.classList.remove('hidden');
        isValid = false;
    }
    
    requiredFields.forEach(fieldId => {
        const field = document.getElementById(fieldId);
        const errorElement = document.getElementById(`error${fieldId.charAt(0).toUpperCase() + fieldId.slice(1)}`);
        
        if (!field.value) {
            errorElement.classList.remove('hidden');
            isValid = false;
        } else {
            errorElement.classList.add('hidden');
        }
    });
    
    return isValid;
}

// Close modal function
function closeModalTambahStaff() {
    document.getElementById('modalTambahStaff').classList.add('hidden');
    resetForm();
    
    // Clean up camera
    if (faceStream) {
        faceStream.getTracks().forEach(track => track.stop());
    }
}

// Reset form function
function resetForm() {
    // Reset form fields
    document.getElementById('namaStaff').value = '';
    document.getElementById('emailStaff').value = '';
    document.getElementById('passwordStaff').value = '';
    document.getElementById('peranStaff').selectedIndex = 0;
    document.getElementById('waktuMulai').value = '';
    document.getElementById('waktuSelesai').value = '';
    document.getElementById('outletStaff').selectedIndex = 0;
    
    // Reset face capture
    capturedFaceData = null;
    document.getElementById('capturedFacePreview').classList.add('hidden');
    document.getElementById('btnStartCamera').classList.remove('hidden');
    document.getElementById('btnCaptureFace').classList.add('hidden');
    document.getElementById('btnRetryCapture').classList.add('hidden');
    document.getElementById('faceRegistrationStatus').textContent = 'Belum direkam';
    document.getElementById('faceRegistrationStatus').className = 'text-xs px-2 py-1 rounded-full bg-gray-100 text-gray-600';
    document.getElementById('faceCaptureStatus').innerHTML = '<p class="text-gray-600">Klik "Mulai Kamera" untuk memulai registrasi wajah</p>';
    document.getElementById('errorFaceCapture').classList.add('hidden');
    
    // Hide all errors
    document.querySelectorAll('[id^="error"]').forEach(el => {
        el.classList.add('hidden');
    });
}

// Notification function
function showNotification(type, message) {
    // Check if notification system exists
    if (window.showToast) {
        window.showToast(message, type);
    } else {
        // Simple fallback notification
        const notification = document.createElement('div');
        notification.className = `fixed top-4 right-4 z-50 px-6 py-3 rounded-lg shadow-lg ${
            type === 'success' ? 'bg-green-100 text-green-800 border-l-4 border-green-500' :
            'bg-red-100 text-red-800 border-l-4 border-red-500'
        }`;
        notification.textContent = message;
        
        document.body.appendChild(notification);
        
        // Auto remove after 5 seconds
        setTimeout(() => {
            notification.remove();
        }, 5000);
    }
}

// Profile Image Handling
const profileImageInput = document.getElementById('profileImage');
const profileImagePreview = document.getElementById('profileImagePreview');
const btnRemoveProfileImage = document.getElementById('btnRemoveProfileImage');
let profileImageData = null;

profileImageInput.addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
        // Validate file
        if (!file.type.match('image/jpeg') && !file.type.match('image/png') && !file.type.match('image/jpg')) {
            document.getElementById('errorProfileImage').textContent = 'Hanya format JPG, PNG yang diizinkan';
            document.getElementById('errorProfileImage').classList.remove('hidden');
            return;
        }
        
        if (file.size > 2 * 1024 * 1024) { // 2MB
            document.getElementById('errorProfileImage').textContent = 'Ukuran file maksimal 2MB';
            document.getElementById('errorProfileImage').classList.remove('hidden');
            return;
        }
        
        // Hide error
        document.getElementById('errorProfileImage').classList.add('hidden');
        
        // Preview image
        const reader = new FileReader();
        reader.onload = function(e) {
            profileImagePreview.src = e.target.result;
            profileImageData = file; // Store file object
            btnRemoveProfileImage.classList.remove('hidden');
        };
        reader.readAsDataURL(file);
    }
});

// Remove profile image
btnRemoveProfileImage.addEventListener('click', function() {
    profileImageData = null;
    profileImageInput.value = '';
    profileImagePreview.src = '/images/default-avatar.png';
    btnRemoveProfileImage.classList.add('hidden');
});

// Form Submission
// document.getElementById('btnTambahStaff').addEventListener('click', async function() {
//     // Validate form
//     if (!validateForm()) {
//         return;
//     }

//     // Validate shift times
//     const waktuMulai = document.getElementById('waktuMulai').value;
//     const waktuSelesai = document.getElementById('waktuSelesai').value;
//     if (waktuMulai && waktuSelesai && waktuMulai >= waktuSelesai) {
//         document.getElementById('errorWaktuSelesai').textContent = 'Waktu selesai harus lebih besar dari waktu mulai';
//         document.getElementById('errorWaktuSelesai').classList.remove('hidden');
//         return;
//     }

//     // Prepare form data
//     const formData = new FormData();
//     formData.append('name', document.getElementById('namaStaff').value.trim());
//     formData.append('email', document.getElementById('emailStaff').value.trim());
//     formData.append('password', document.getElementById('passwordStaff').value);
//     formData.append('role', document.getElementById('peranStaff').value);
//     formData.append('start_time', waktuMulai);
//     formData.append('end_time', waktuSelesai);
//     formData.append('outlet_id', document.getElementById('outletStaff').value);

    
//     // Add profile image if selected
//     if (profileImageData) {
//         formData.append('profile_image', profileImageData);
//     }

//     try {
//         // Show loading state
//         const btn = this;
//         const originalText = btn.innerHTML;
//         btn.innerHTML = '<i data-lucide="loader-2" class="w-4 h-4 animate-spin"></i><span>Menyimpan...</span>';
//         btn.disabled = true;

//         // Send to backend to create staff
//         const response = await fetch('/api/user/register', {
//             method: 'POST',
//             headers: {
//                 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
//             },
//             body: formData
//         });

//         const data = await response.json();

//         if (response.ok && data.success) {
//             const userId = data.data.id;
            
//             // If face data exists, register it
//             if (capturedFaceData && userId) {
//                 try {
//                     const base64FaceData = await blobToBase64(capturedFaceData);
                    
//                     const faceResponse = await fetch('/api/face/register', {
//                         method: 'POST',
//                         headers: {
//                             'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
//                             'Content-Type': 'application/json'
//                         },
//                         body: JSON.stringify({
//                             user_id: userId,
//                             image: base64FaceData
//                         })
//                     });
                    
//                     const faceData = await faceResponse.json();
//                     console.log('Face registration:', faceData);
//                 } catch (faceError) {
//                     console.error('Face registration error:', faceError);
//                     // Continue even if face registration fails
//                 }
//             }
            
//             // Success
//             showNotification('success', 'Staff berhasil ditambahkan!');
//             closeModalTambahStaff();
//             // Optionally reload or update staff list
//             if (window.refreshStaffList) {
//                 window.refreshStaffList();
//             }
//         } else {
//             // Error
//             showNotification('error', data.message || 'Gagal menambahkan staff');
//         }

//     } catch (error) {
//         console.error('Error adding staff:', error);
//         showNotification('error', 'Terjadi kesalahan saat menambahkan staff');
//     } finally {
//         // Reset button state
//         btn.innerHTML = originalText;
//         btn.disabled = false;
//         if (window.lucide && window.lucide.createIcons) {
//             window.lucide.createIcons();
//         }
//     }
// });

// Form validation function
function validateForm() {
    let isValid = true;
    
    const requiredFields = [
        'namaStaff', 'emailStaff', 'passwordStaff', 
        'peranStaff', 'waktuMulai', 'waktuSelesai', 'outletStaff'
    ];
    
    // Email validation regex
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    const emailField = document.getElementById('emailStaff');
    const emailError = document.getElementById('errorEmailStaff');
    if (emailField.value && !emailRegex.test(emailField.value)) {
        emailError.textContent = 'Format email tidak valid';
        emailError.classList.remove('hidden');
        isValid = false;
    }
    
    // Password validation
    const passwordField = document.getElementById('passwordStaff');
    const passwordError = document.getElementById('errorPasswordStaff');
    if (passwordField.value && passwordField.value.length < 8) {
        passwordError.textContent = 'Password minimal 8 karakter';
        passwordError.classList.remove('hidden');
        isValid = false;
    }
    
    requiredFields.forEach(fieldId => {
        const field = document.getElementById(fieldId);
        const errorElement = document.getElementById(`error${fieldId.charAt(0).toUpperCase() + fieldId.slice(1)}`);
        
        if (!field.value) {
            errorElement.classList.remove('hidden');
            isValid = false;
        } else {
            errorElement.classList.add('hidden');
        }
    });
    
    return isValid;
}

// Close modal function
// function closeModalTambahStaff() {
//     document.getElementById('modalTambahStaff').classList.add('hidden');
//     // Clean up camera
//     if (faceStream) {
//         faceStream.getTracks().forEach(track => track.stop());
//     }
// }

// // Notification function (you can reuse from your existing code)
// function showNotification(type, message) {
//     // Your existing notification implementation
//     console.log(`${type}: ${message}`);
// }
</script>