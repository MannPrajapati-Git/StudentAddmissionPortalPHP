<?php include 'includes/header.php'; ?>

<!-- Scan View -->
<div class="scan-wrap">
  <div class="scan-title-wrap">
    <h1>AI Admissions OCR</h1>
  </div>

  <div class="scan-card">
    <div class="scan-top">
      <span>Form Image OCR</span>
      <button id="config-btn" class="api-key-btn">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <circle cx="12" cy="12" r="3"></circle>
          <path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"></path>
        </svg>
        Configure API
      </button>
    </div>

    <!-- Drop Area -->
    <div id="scan-area" class="scan-drop-area">
      <div id="scan-placeholder" class="scan-drop-placeholder">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
          <polyline points="17 8 12 3 7 8"></polyline>
          <line x1="12" y1="3" x2="12" y2="15"></line>
        </svg>
        <p><span>Click to upload</span> or drag and drop admission form</p>
        <small>Supports PNG, JPG, JPEG (Max 5MB)</small>
      </div>
      <img id="scan-preview" src="" class="scan-preview-img" style="display: none;">
      <button id="scan-remove" class="scan-remove-btn" style="display: none;">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
      </button>
      <input type="file" id="scan-input" accept="image/*" style="display: none;">
    </div>

    <!-- Scan Button -->
    <button id="scan-btn" class="btn-scan" disabled>
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
        <path d="M3 7V5a2 2 0 0 1 2-2h2"></path>
        <path d="M17 3h2a2 2 0 0 1 2 2v2"></path>
        <path d="M21 17v2a2 2 0 0 1-2 2h-2"></path>
        <path d="M7 21H5a2 2 0 0 1-2-2v-2"></path>
        <line x1="7" y1="12" x2="17" y2="12"></line>
        <line x1="7" y1="8" x2="17" y2="8"></line>
        <line x1="7" y1="16" x2="17" y2="16"></line>
      </svg>
      <span>Extract Data with Gemini-3</span>
    </button>
  </div>
</div>

<!-- Modal Overlay (Indigo/Slate style) -->
<div id="modal-overlay" class="modal-overlay print-hidden">
  <div class="modal-box">
    <div class="modal-header">
      <h3>
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <circle cx="12" cy="12" r="3"></circle>
          <path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"></path>
        </svg>
        AI Configuration
      </h3>
      <button id="close-modal" class="modal-close-btn">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
      </button>
    </div>
    <p class="modal-desc">Configure your Google Gemini API settings for intelligent form processing.</p>
    
    <label class="form-group"><span style="font-size:0.875rem; font-weight:500;">Google Gemini API Key</span></label>
    <input type="password" id="gemini-key" class="modal-input" placeholder="Paste your API key here">
    
    <label class="form-group"><span style="font-size:0.875rem; font-weight:500;">Model Version</span></label>
    <input type="text" id="gemini-model" class="modal-input" placeholder="gemini-3-flash-preview">
    
    <div class="modal-footer">
      <button id="cancel-config" class="btn-cancel">Cancel</button>
      <button id="save-config" class="btn-save">Update Configuration</button>
    </div>
  </div>
</div>

<script>
  $(document).ready(() => {
    // Initialize the scanning logic from app.js
    APP.initScan();

    // Specific UI cleanup for the scan-remove button (syncing with APP state)
    $('#scan-remove').on('click', (e) => {
      e.stopPropagation();
      $('#scan-input').val('');
      $('#scan-preview').attr('src', '').hide();
      $('#scan-placeholder').css('display', 'flex');
      $('#scan-remove').hide();
      $('#scan-btn').prop('disabled', true);
      APP.currentScanBase64 = null; // Clear global state
    });
  });
</script>

<?php include 'includes/footer.php'; ?>
