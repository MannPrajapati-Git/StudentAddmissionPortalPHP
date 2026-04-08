/**
 * Student Admission Portal - jQuery & AJAX Logic
 * Migrated from Vanilla JS / LocalStorage to jQuery / API.php
 */

const APP = {
  API_URL: 'api.php',
  API_KEY_STORAGE: 'gemini_api_key',
  MODEL_STORAGE: 'gemini_model',
  
  INITIAL_PROFILE: {
    id: '', timestamp: '', method: 'manual',
    studentName: '', surname: '', fatherName: '', fatherOccupation: '', motherName: '',
    dob: '', contactNo: '', email: '', gender: 'Male',
    medicalDiseases: 'No', medicalDetails: '', fromAhmedabad: 'No', residentType: 'Dayscholar',
    transportation: 'Self', area: '', currentAddress: '',
    course: '', trainingType: '', college: '', degree: '', semester: '', reference: '',
    studentPhoto: '', aadhaarPhoto: ''
  },

  // --- Data Persistence (AJAX) ---

  getProfiles: (callback) => {
    $.ajax({
      url: `${APP.API_URL}?action=get_profiles`,
      method: 'GET',
      dataType: 'json',
      success: (data) => callback(data),
      error: (xhr) => APP.showToast('Failed to load profiles', 'error')
    });
  },

  saveProfile: (data, callback) => {
    $.ajax({
      url: `${APP.API_URL}?action=save_profile`,
      method: 'POST',
      contentType: 'application/json',
      data: JSON.stringify(data),
      success: (res) => {
        if (res.status === 'success') {
          callback(res.profile);
        } else {
          APP.showToast(res.message, 'error');
        }
      },
      error: () => APP.showToast('Failed to save profile', 'error')
    });
  },

  deleteProfile: (id, callback) => {
    if (!confirm("Are you sure you want to delete this profile?")) return;
    $.ajax({
      url: `${APP.API_URL}?action=delete_profile&id=${id}`,
      method: 'GET',
      success: (res) => {
        if (res.status === 'success') {
          APP.showToast('Profile deleted successfully!');
          callback();
        } else {
          APP.showToast(res.message, 'error');
        }
      },
      error: () => APP.showToast('Failed to delete profile', 'error')
    });
  },

  // --- UI Helpers ---

  showToast: (message, type = 'success') => {
    const $container = $('#toast-container');
    if (!$container.length) return;
    
    const icon = type === 'success' 
      ? '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"></polyline></svg>'
      : '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>';
    
    const $toast = $(`<div class="toast toast-${type}">${icon} <span>${message}</span></div>`);
    $container.append($toast);
    
    setTimeout(() => $toast.addClass('show'), 10);
    setTimeout(() => {
      $toast.removeClass('show');
      setTimeout(() => $toast.remove(), 300);
    }, 3000);
  },

  fileToBase64: (file) => {
    return new Promise((resolve, reject) => {
      const reader = new FileReader();
      reader.readAsDataURL(file);
      reader.onload = () => resolve(reader.result);
      reader.onerror = (error) => reject(error);
    });
  },

  // --- Page Initializers ---

  initDashboard: () => {
    APP.getProfiles((profiles) => {
      $('#total-profiles').text(profiles.length);
    });
  },

  initForm: () => {
    const urlParams = new URLSearchParams(window.location.search);
    const editId = urlParams.get('edit');
    const $form = $('#admission-form');
    let currentMethod = 'manual';

    if (editId) {
      APP.getProfiles((profiles) => {
        const profile = profiles.find(p => p.id === editId);
        if (profile) {
          $('#form-title').text('Edit Admission Profile');
          $('#submit-btn-text').text('Update Profile');
          currentMethod = profile.method;
          APP.fillForm(profile);
        }
      });
    } else {
      const scannedData = sessionStorage.getItem('scanned_profile');
      if (scannedData) {
        const profile = JSON.parse(scannedData);
        APP.fillForm(profile);
        currentMethod = 'ai';
        sessionStorage.removeItem('scanned_profile');
        APP.showToast('Data extracted from scan! Please review.');
      }
    }

    $form.on('submit', (e) => {
      e.preventDefault();
      const formData = new FormData($form[0]);
      const data = { ...APP.INITIAL_PROFILE, ...Object.fromEntries(formData.entries()) };
      
      data.studentPhoto = $('#studentPhotoBase64').val();
      data.aadhaarPhoto = $('#aadhaarPhotoBase64').val();
      data.method = currentMethod;
      if (editId) data.id = editId;

      APP.saveProfile(data, () => {
        APP.showToast(editId ? 'Profile updated!' : 'Student admitted!');
        setTimeout(() => location.href = 'profiles.php', 1000);
      });
    });
  },

  fillForm: (data) => {
    Object.keys(data).forEach(key => {
      const $input = $(`[name="${key}"]`);
      if ($input.length) {
        $input.val(data[key]);
        if (key === 'medicalDiseases' && data[key] === 'Yes') {
           $('#medical-details-wrap').show();
        }
      }
    });
    
    if (data.studentPhoto) {
      $('#student-photo-preview').attr('src', data.studentPhoto).show();
      $('#student-photo-placeholder').hide();
      $('#studentPhotoBase64').val(data.studentPhoto);
    }
    if (data.aadhaarPhoto) {
      $('#aadhaar-photo-preview').attr('src', data.aadhaarPhoto).show();
      $('#aadhaar-photo-placeholder').hide();
      $('#aadhaarPhotoBase64').val(data.aadhaarPhoto);
    }
  },

  initProfiles: () => {
    $('#search-profiles').on('input', () => {
      if (typeof APP.renderProfiles === 'function') APP.renderProfiles();
    });
  },

  currentScanBase64: null,

  initScan: () => {
    const $area = $('#scan-area');
    const $input = $('#scan-input');
    const $preview = $('#scan-preview');
    const $placeholder = $('#scan-placeholder');
    const $btn = $('#scan-btn');
    const $removeBtn = $('#scan-remove');

    // Robust file selection trigger
    $area.on('click', () => $input[0].click());

    // Drag and Drop implementation
    $area.on('dragover', (e) => {
      e.preventDefault();
      e.stopPropagation();
      $area.addClass('drag-over');
    });

    $area.on('dragleave drop', (e) => {
      e.preventDefault();
      e.stopPropagation();
      $area.removeClass('drag-over');
    });

    const handleFile = async (file) => {
       if (file && file.type.startsWith('image/')) {
        APP.currentScanBase64 = await APP.fileToBase64(file);
        $preview.attr('src', APP.currentScanBase64).show();
        $placeholder.hide();
        $removeBtn.css('display', 'flex');
        $btn.prop('disabled', false);
      } else if (file) {
        APP.showToast('Please upload an image file.', 'error');
      }
    };

    $input.on('change', (e) => handleFile(e.target.files[0]));
    
    $area.on('drop', (e) => {
      const file = e.originalEvent.dataTransfer.files[0];
      handleFile(file);
    });

    $btn.on('click', async () => {
      const key = localStorage.getItem(APP.API_KEY_STORAGE);
      const model = localStorage.getItem(APP.MODEL_STORAGE) || 'gemini-3-flash-preview';
      if (!key) { APP.openConfigModal(); return; }
      if (!APP.currentScanBase64) { APP.showToast('No image selected', 'error'); return; }

      $btn.prop('disabled', true);
      const originalHtml = $btn.html();
      $btn.html('<svg class="animate-spin" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="2" x2="12" y2="6"></line><line x1="12" y1="18" x2="12" y2="22"></line><line x1="4.93" y1="4.93" x2="7.76" y2="7.76"></line><line x1="16.24" y1="16.24" x2="19.07" y2="19.07"></line><line x1="2" y1="12" x2="6" y2="12"></line><line x1="18" y1="12" x2="22" y2="12"></line><line x1="4.93" y1="19.07" x2="7.76" y2="16.24"></line><line x1="16.24" y1="7.76" x2="19.07" y2="4.93"></line></svg> Analyzing Image...');

      try {
        const prompt = `Extract admission form data into a JSON object with these EXACT keys: studentName, surname, gender (Male/Female), dob (YYYY-MM-DD), contactNo, email, fatherName, fatherOccupation, motherName, medicalDiseases (Yes/No), medicalDetails, fromAhmedabad (Yes/No), residentType, transportation, area, currentAddress, course, trainingType, college, degree, semester, reference. Return ONLY raw JSON.`;
        
        $.ajax({
          url: `https://generativelanguage.googleapis.com/v1beta/models/${model}:generateContent?key=${key}`,
          method: 'POST',
          contentType: 'application/json',
          data: JSON.stringify({
            contents: [{ parts: [{ text: prompt }, { inlineData: { mimeType: "image/jpeg", data: APP.currentScanBase64.split(',')[1] } }] }],
            generationConfig: { responseMimeType: "application/json" }
          }),
          success: (json) => {
            let text = json.candidates?.[0]?.content?.parts?.[0]?.text;
            if (text) {
              text = text.replace(/```json/g, '').replace(/```/g, '').trim();
              const extracted = JSON.parse(text);
              sessionStorage.setItem('scanned_profile', JSON.stringify({ ...APP.INITIAL_PROFILE, ...extracted, method: 'ai', studentPhoto: APP.currentScanBase64 }));
              location.href = 'admission.php';
            } else {
              throw new Error("AI could not extract data.");
            }
          },
          error: (xhr) => {
            APP.showToast('API Error: ' + xhr.status, 'error');
            $btn.prop('disabled', false).html(originalHtml);
          }
        });
      } catch (e) {
        APP.showToast(e.message, 'error');
        $btn.prop('disabled', false).html(originalHtml);
      }
    });

    $('#config-btn').on('click', () => APP.openConfigModal());
    $('#close-modal').on('click', () => APP.closeConfigModal());
    $('#cancel-config').on('click', () => APP.closeConfigModal());
    $('#save-config').on('click', () => {
      const keyInput = $('#gemini-key').val();
      const modelInput = $('#gemini-model').val();
      if (!keyInput) { APP.showToast('API Key required', 'error'); return; }
      localStorage.setItem(APP.API_KEY_STORAGE, keyInput);
      localStorage.setItem(APP.MODEL_STORAGE, modelInput);
      APP.closeConfigModal();
      APP.showToast('Config updated!');
    });
  },

  openConfigModal: () => {
    const $m = $('#modal-overlay');
    if($m.length) {
      $m.addClass('show');
      $('#gemini-key').val(localStorage.getItem(APP.API_KEY_STORAGE) || '');
      $('#gemini-model').val(localStorage.getItem(APP.MODEL_STORAGE) || 'gemini-3-flash-preview');
    }
  },

  closeConfigModal: () => $('#modal-overlay').removeClass('show'),

  initProfileView: (callback) => {
    const id = new URLSearchParams(window.location.search).get('id');
    APP.getProfiles((profiles) => {
      const profile = profiles.find(p => p.id === id);
      callback(profile);
    });
  },

  // --- Migration: LocalStorage to Server ---
  migrateData: () => {
    // Only migrate on specific view pages to avoid interrupting form entry
    const path = window.location.pathname;
    if (!(path.includes('index.php') || path.includes('profiles.php') || path.endsWith('/'))) return;

    const localData = localStorage.getItem('admission_profiles');
    if (localData) {
      const profiles = JSON.parse(localData);
      if (profiles.length > 0) {
        console.log("Migrating localStorage data to server...");
        let migratedCount = 0;
        profiles.forEach(p => {
          APP.saveProfile(p, () => {
            migratedCount++;
            if (migratedCount === profiles.length) {
              localStorage.removeItem('admission_profiles');
              console.log("Migration complete. Local storage cleared.");
              location.reload();
            }
          });
        });
      }
    }
  }
};

// Start migration check on load
$(document).ready(() => {
  APP.migrateData();
});
