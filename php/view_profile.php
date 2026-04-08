<?php include 'includes/header.php'; ?>

<!-- Action Buttons (hidden on print) -->
<div class="view-actions print-hidden">
  <button onclick="window.print()" class="btn-dl">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
      <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
      <polyline points="7 10 12 15 17 10"></polyline>
      <line x1="12" y1="15" x2="12" y2="3"></line>
    </svg>
    Download PDF
  </button>
  <button onclick="window.print()" class="btn-print">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
      <polyline points="6 9 6 2 18 2 18 9"></polyline>
      <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path>
      <rect x="6" y="14" width="12" height="8"></rect>
    </svg>
    Print Form
  </button>
</div>

<!-- Print Layout (max-w-4xl equivalent) -->
<div class="view-wrap">

  <!-- The print card -->
  <div class="pcard" id="print-content">

    <!-- === HEADER === -->
    <div class="pcard-header">
      <div>
        <h1 class="pcard-org">Akash Technolabs</h1>
        <p class="pcard-sub">Official Student Admission Form</p>
      </div>
      <div class="pcard-meta">
        <div>Form ID: <span id="v-id">--</span></div>
        <div>Date: <span id="v-date">--</span></div>
      </div>
    </div>

    <!-- === STUDENT INFO ROW === -->
    <!-- Flex row: photo left, grid right (2 cols) -->
    <div class="pcard-student-row">

      <!-- Photo -->
      <div class="pcard-photo-wrap">
        <div class="pcard-photo-box">
          <img id="v-photo" src="" style="display:none; width:100%; height:100%; object-fit:cover;">
          <span id="v-photo-placeholder" class="pcard-photo-placeholder">Passport Size Photo</span>
        </div>
      </div>

      <!-- Info grid -->
      <div class="pcard-info">
        <div class="pcard-student-name"><span id="v-name">--</span> <span id="v-surname">--</span></div>
        <div class="pcard-info-grid">
          <div>
            <span class="pcard-label">Course Selected:</span>
            <p class="pcard-val pcard-val-bold" id="v-course">--</p>
          </div>
          <div>
            <span class="pcard-label">Training Type:</span>
            <p class="pcard-val" id="v-trainingType">--</p>
          </div>
          <div>
            <span class="pcard-label">Email ID:</span>
            <p class="pcard-val pcard-val-break" id="v-email">--</p>
          </div>
          <div>
            <span class="pcard-label">Contact No:</span>
            <p class="pcard-val" id="v-contactNo">--</p>
          </div>
        </div>
      </div>
    </div>

    <!-- === TWO PANEL GRID: Personal | Address === -->
    <div class="pcard-panel-row">

      <!-- Personal Details Panel -->
      <div class="ppanel">
        <div class="ppanel-head">Personal Details</div>
        <div class="ppanel-body ppanel-body-2col">
          <div class="pf"><span>Date of Birth:</span><p id="v-dob">--</p></div>
          <div class="pf"><span>Gender:</span><p id="v-gender">--</p></div>
          <div class="pf"><span>Resident Type:</span><p id="v-residentType">--</p></div>
          <div class="pf"><span>Father's Name:</span><p id="v-fatherName">--</p></div>
          <div class="pf"><span>Father's Occ:</span><p id="v-fatherOccupation">--</p></div>
          <div class="pf"><span>Mother's Name:</span><p id="v-motherName">--</p></div>
          <div class="pf"><span>Medical Disease:</span><p id="v-medicalDiseases">--</p></div>
          <div class="pf pf-span2" id="medical-row" style="display:none;"><span>Medical Details:</span><p id="v-medicalDetails" class="pf-small">--</p></div>
        </div>
      </div>

      <!-- Address & Transport Panel -->
      <div class="ppanel">
        <div class="ppanel-head">Address &amp; Transport</div>
        <div class="ppanel-body ppanel-body-1col">
          <div class="pf pf-span2"><span>Current Address:</span><p id="v-currentAddress">--</p></div>
          <div class="ppanel-body-2col">
            <div class="pf"><span>Area:</span><p id="v-area">--</p></div>
            <div class="pf"><span>From Ahmedabad?</span><p id="v-fromAhmedabad">--</p></div>
            <div class="pf"><span>Transport:</span><p id="v-transportation">--</p></div>
            <div class="pf"><span>Reference:</span><p id="v-reference">--</p></div>
          </div>
        </div>
      </div>
    </div>

    <!-- === ACADEMICS PANEL (4-col grid) === -->
    <div class="ppanel pcard-mb">
      <div class="ppanel-head">Academics &amp; College</div>
      <div class="ppanel-body ppanel-body-4col">
        <div class="pf pf-span2"><span>College / University:</span><p id="v-college">--</p></div>
        <div class="pf"><span>Degree / Branch:</span><p id="v-degree">--</p></div>
        <div class="pf"><span>Semester:</span><p id="v-semester">--</p></div>
      </div>
    </div>

    <!-- === IDENTITY VERIFICATION (only if aadhaar exists) === -->
    <div class="ppanel pcard-mb pcard-avoid-break" id="aadhaar-panel" style="display:none;">
      <div class="ppanel-head">Identity Verification (Aadhaar Copy Attached)</div>
      <div class="ppanel-aadhaar-center">
        <div class="ppanel-aadhaar-box">
          <img id="v-aadhaar" src="">
        </div>
      </div>
    </div>

    <!-- === SIGNATURES === -->
    <div class="pcard-sigs pcard-avoid-break">
      <div class="pcard-sig">
        <div class="pcard-sig-line"></div>
        <span class="pcard-sig-label">Student Signature</span>
      </div>
      <div class="pcard-sig">
        <div class="pcard-sig-line"></div>
        <span class="pcard-sig-label">Parent / Guardian Signature</span>
      </div>
    </div>

    <!-- === FOOTER === -->
    <div class="pcard-footer pcard-avoid-break">
      <div>Processed via Akash Technolabs</div>
      <div class="pcard-stamp">
        <div class="pcard-stamp-line"></div>
        <span class="pcard-stamp-label">Authorized Sign / Stamp</span>
      </div>
    </div>

  </div>
</div>

<script>
$(document).ready(() => {
  APP.initProfileView((p) => {
    if (!p) { 
      alert('Profile not found!'); 
      location.href = 'profiles.php'; 
      return; 
    }

    // Simple field map
    const fields = {
      'v-id': p.id ? p.id.toUpperCase() : '--',
      'v-date': p.timestamp ? p.timestamp.split(',')[0] : '--',
      'v-name': p.studentName || '--',
      'v-surname': p.surname || '--',
      'v-course': p.course || '--',
      'v-trainingType': p.trainingType || '--',
      'v-email': p.email || '--',
      'v-contactNo': p.contactNo || '--',
      'v-dob': p.dob || '--',
      'v-gender': p.gender || '--',
      'v-residentType': p.residentType || '--',
      'v-fatherName': p.fatherName || '--',
      'v-fatherOccupation': p.fatherOccupation || 'N/A',
      'v-motherName': p.motherName || 'N/A',
      'v-medicalDiseases': p.medicalDiseases || '--',
      'v-medicalDetails': p.medicalDetails || '--',
      'v-currentAddress': p.currentAddress || '--',
      'v-area': p.area || 'N/A',
      'v-fromAhmedabad': p.fromAhmedabad || '--',
      'v-transportation': p.transportation || '--',
      'v-reference': p.reference || 'N/A',
      'v-college': p.college || 'N/A',
      'v-degree': p.degree || 'N/A',
      'v-semester': p.semester || 'N/A',
    };

    Object.entries(fields).forEach(([id, val]) => {
      $(`#${id}`).text(val);
    });

    // Medical details row
    if (p.medicalDiseases === 'Yes') {
      $('#medical-row').show();
    }

    // Student photo
    if (p.studentPhoto) {
      $('#v-photo').attr('src', p.studentPhoto).show();
      $('#v-photo-placeholder').hide();
    }

    // Aadhaar photo
    if (p.aadhaarPhoto) {
      $('#v-aadhaar').attr('src', p.aadhaarPhoto);
      $('#aadhaar-panel').show();
    }
  });
});
</script>

<?php include 'includes/footer.php'; ?>
