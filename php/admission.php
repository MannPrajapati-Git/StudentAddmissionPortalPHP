<?php include 'includes/header.php'; ?>

<!-- Manual/Edit Form View -->
<div class="form-wrap">
  <div class="form-title-wrap">
    <h1 id="form-title">Manual Admission Entry</h1>
  </div>

  <form id="admission-form">
    <!-- Hidden inputs for method and photos -->
    <input type="hidden" name="method" value="manual">
    <input type="hidden" id="studentPhotoBase64" name="studentPhoto">
    <input type="hidden" id="aadhaarPhotoBase64" name="aadhaarPhoto">

    <!-- Photo Section -->
    <div class="form-card">
      <div class="photo-upload-grid">
        <!-- Student Photo -->
        <div class="photo-row">
          <div id="student-photo-placeholder" class="photo-box empty">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
              <polyline points="17 8 12 3 7 8"></polyline>
              <line x1="12" y1="3" x2="12" y2="15"></line>
            </svg>
          </div>
          <img id="student-photo-preview" src="" class="photo-box" style="display: none;">
          <div class="photo-actions">
            <label class="form-group"><span style="font-weight: 600; font-size: 0.875rem;">Student Passport Photo</span></label>
            <input type="file" id="student-photo-input" accept="image/*" style="display: none;">
            <button type="button" id="student-photo-btn" class="upload-label">
              Upload Image
            </button>
            <span class="upload-hint">Max 2MB</span>
          </div>
        </div>

        <!-- Aadhaar Photo -->
        <div class="photo-row">
          <div id="aadhaar-photo-placeholder" class="photo-box empty">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
              <polyline points="17 8 12 3 7 8"></polyline>
              <line x1="12" y1="3" x2="12" y2="15"></line>
            </svg>
          </div>
          <img id="aadhaar-photo-preview" src="" class="photo-box" style="display: none;">
          <div class="photo-actions">
            <label class="form-group"><span style="font-weight: 600; font-size: 0.875rem;">Aadhaar Card Copy</span></label>
            <input type="file" id="aadhaar-photo-input" accept="image/*" style="display: none;">
            <button type="button" id="aadhaar-photo-btn" class="upload-label">
              Upload Image
            </button>
            <span class="upload-hint">Max 2MB</span>
          </div>
        </div>
      </div>
    </div>

    <!-- Personal Details -->
    <div class="form-card">
      <div class="form-card-header">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
          <circle cx="8.5" cy="7" r="4"></circle>
          <line x1="20" y1="8" x2="20" y2="14"></line>
          <line x1="23" y1="11" x2="17" y2="11"></line>
        </svg>
        <h3>Personal Details</h3>
      </div>
      <div class="form-grid-3">
        <div class="form-group">
          <label>Student Name <span class="req">*</span></label>
          <input type="text" name="studentName" class="form-input" required>
        </div>
        <div class="form-group">
          <label>Surname <span class="req">*</span></label>
          <input type="text" name="surname" class="form-input" required>
        </div>
        <div class="form-group">
          <label>Gender <span class="req">*</span></label>
          <select name="gender" class="form-select" required>
            <option value="Male">Male</option>
            <option value="Female">Female</option>
            <option value="Other">Other</option>
          </select>
        </div>
        <div class="form-group">
          <label>Date of Birth <span class="req">*</span></label>
          <input type="date" name="dob" class="form-input" required>
        </div>
        <div class="form-group">
          <label>Contact No <span class="req">*</span></label>
          <input type="tel" name="contactNo" class="form-input" required>
        </div>
        <div class="form-group">
          <label>Email <span class="req">*</span></label>
          <input type="email" name="email" class="form-input" required>
        </div>
        <div class="form-group">
          <label>Father's Name <span class="req">*</span></label>
          <input type="text" name="fatherName" class="form-input" required>
        </div>
        <div class="form-group">
          <label>Father's Occupation</label>
          <input type="text" name="fatherOccupation" class="form-input">
        </div>
        <div class="form-group">
          <label>Mother's Name</label>
          <input type="text" name="motherName" class="form-input">
        </div>
      </div>
    </div>

    <!-- Residence & Health -->
    <div class="form-card">
      <div class="form-card-header">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
          <circle cx="12" cy="10" r="3"></circle>
        </svg>
        <h3>Health & Residence</h3>
      </div>
      <div class="form-grid-3">
        <div class="form-group">
          <label>Medical Diseases?</label>
          <select name="medicalDiseases" class="form-select" id="medical-select">
            <option value="No">No</option>
            <option value="Yes">Yes</option>
          </select>
        </div>
        <div class="form-group col-span-2" id="medical-details-wrap" style="display: none;">
          <label>Disease Details</label>
          <input type="text" name="medicalDetails" class="form-input">
        </div>
        <div class="form-group">
          <label>From Ahmedabad?</label>
          <select name="fromAhmedabad" class="form-select">
            <option value="No">No</option>
            <option value="Yes">Yes</option>
          </select>
        </div>
        <div class="form-group">
          <label>Resident Type</label>
          <select name="residentType" class="form-select">
            <option value="Home">Home</option>
            <option value="Hostel">Hostel</option>
            <option value="PG">PG</option>
            <option value="Rent">Rent</option>
            <option value="Relative">Relative</option>
          </select>
        </div>
        <div class="form-group">
          <label>Transportation</label>
          <select name="transportation" class="form-select">
            <option value="Own Vehicle">Own Vehicle</option>
            <option value="Metro">Metro</option>
            <option value="BRTS">BRTS</option>
            <option value="AMTS">AMTS</option>
            <option value="Rapido">Rapido</option>
            <option value="GSRTC">GSRTC</option>
            <option value="Train">Train</option>
            <option value="Other">Other</option>
          </select>
        </div>
        <div class="form-group">
          <label>Area</label>
          <input type="text" name="area" class="form-input">
        </div>
        <div class="form-group col-span-2">
          <label>Current Address <span class="req">*</span></label>
          <textarea name="currentAddress" class="form-textarea" rows="4" required></textarea>
        </div>
      </div>
    </div>

    <!-- Academics & Training -->
    <div class="form-card">
      <div class="form-card-header">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path>
          <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path>
        </svg>
        <h3>Academic & Training Details</h3>
      </div>
      <div class="form-grid-3">
        <div class="form-group">
          <label>Course <span class="req">*</span></label>
          <input type="text" name="course" class="form-input" required>
        </div>
        <div class="form-group">
          <label>Training Type</label>
          <select name="trainingType" class="form-select">
            <option value="">None</option>
            <option value="Professional Course">Professional Course</option>
            <option value="Project Training">Project Training</option>
            <option value="Internship">Internship</option>
            <option value="120 Hours">120 Hours</option>
          </select>
        </div>
        <div class="form-group">
          <label>College/University</label>
          <input type="text" name="college" class="form-input">
        </div>
        <div class="form-group">
          <label>Degree/Branch</label>
          <input type="text" name="degree" class="form-input">
        </div>
        <div class="form-group">
          <label>Semester</label>
          <input type="text" name="semester" class="form-input">
        </div>
        <div class="form-group">
          <label>Reference</label>
          <select name="reference" class="form-select">
            <option value="">None</option>
            <option value="Google">Google</option>
            <option value="Friends">Friends</option>
            <option value="Relative">Relative</option>
            <option value="College Faculty">College Faculty</option>
            <option value="Social Media">Social Media</option>
            <option value="Workshop">Workshop</option>
            <option value="Seminar">Seminar</option>
            <option value="Other">Other</option>
          </select>
        </div>
      </div>
    </div>

    <!-- Form Actions -->
    <div class="form-actions">
      <button type="button" class="btn-form-cancel" onclick="location.href='index.php'">Cancel</button>
      <button type="submit" class="btn-form-submit">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"></path>
          <polyline points="17 21 17 13 7 13 7 21"></polyline>
          <polyline points="7 3 7 8 15 8"></polyline>
        </svg>
        <span id="submit-btn-text">Save & Admit Student</span>
      </button>
    </div>
  </form>
</div>

<script>
  $(document).ready(() => {
    APP.initForm();
    
    // Toggle medical details
    $('#medical-select').on('change', function() {
      $('#medical-details-wrap').toggle($(this).val() === 'Yes');
    });

    // Handle photo uploads
    const setupPhoto = (id, targetId, placeholderId, hiddenId, btnId) => {
      const $input = $(`#${id}`);
      const $preview = $(`#${targetId}`);
      const $placeholder = $(`#${placeholderId}`);
      const $hidden = $(`#${hiddenId}`);
      const $btn = $(`#${btnId}`);

      $btn.on('click', () => $input[0].click());

      $input.on('change', async (e) => {
        const file = e.target.files[0];
        if (file) {
          if (file.size > 2 * 1024 * 1024) {
            APP.showToast('File size should be less than 2MB', 'error');
            return;
          }
          const base64 = await APP.fileToBase64(file);
          $preview.attr('src', base64).show();
          $placeholder.hide();
          $hidden.val(base64);
        }
      });
    };

    setupPhoto('student-photo-input', 'student-photo-preview', 'student-photo-placeholder', 'studentPhotoBase64', 'student-photo-btn');
    setupPhoto('aadhaar-photo-input', 'aadhaar-photo-preview', 'aadhaar-photo-placeholder', 'aadhaarPhotoBase64', 'aadhaar-photo-btn');
  });
</script>

<?php include 'includes/footer.php'; ?>
