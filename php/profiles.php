<?php include 'includes/header.php'; ?>

<!-- Profiles View -->
<div class="profiles-header">
  <h1>Student Admission Database</h1>
  <div class="profiles-actions">
    <div class="search-wrap">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
        <circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line>
      </svg>
      <input type="text" id="search-profiles" class="search-input" placeholder="Search students...">
    </div>
    <button onclick="location.href='admission.php'" class="btn-add-student">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
        <path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="8.5" cy="7" r="4"></circle><line x1="20" y1="8" x2="20" y2="14"></line><line x1="23" y1="11" x2="17" y2="11"></line>
      </svg>
      Add Student
    </button>
  </div>
</div>

<!-- Desktop Table -->
<div class="desktop-table">
  <div class="table-wrap">
    <div class="table-scroll">
      <table>
        <thead>
          <tr>
            <th>Full Name & ID</th>
            <th>Course & College</th>
            <th>Contact Details</th>
            <th>Entry Method</th>
            <th style="text-align: right;">Actions</th>
          </tr>
        </thead>
        <tbody id="profiles-table-body">
          <!-- JS Render -->
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- Mobile Cards -->
<div class="mobile-cards" id="profiles-mobile-container">
  <!-- JS Render -->
</div>

<script>
  $(document).ready(() => {
    // Custom renderers for Profiles
    APP.renderProfiles = () => {
      const query = $('#search-profiles').val().toLowerCase();
      
      APP.getProfiles((allProfiles) => {
        const profiles = allProfiles.filter(p => 
          (p.studentName + ' ' + p.surname + ' ' + p.id + ' ' + p.course + ' ' + p.college).toLowerCase().includes(query)
        );

        const $tableBody = $('#profiles-table-body');
        const $mobileContainer = $('#profiles-mobile-container');

        if (profiles.length === 0) {
          $tableBody.html('<tr><td colspan="5" class="no-profiles-msg">No admission records found matching your search.</td></tr>');
          $mobileContainer.html('<div class="no-profiles-msg">No admission records found.</div>');
          return;
        }

        // Desktop Table
        $tableBody.html(profiles.map(p => `
          <tr>
            <td>
              <div class="td-student">
                ${p.studentPhoto 
                  ? `<img src="${p.studentPhoto}" class="td-avatar-img">`
                  : `<div class="td-avatar-text">${p.studentName[0]}${p.surname[0]}</div>`
                }
                <div>
                  <div class="td-name">${p.studentName} ${p.surname}</div>
                  <div class="td-sub">ID: ${p.id.substring(4, 10).toUpperCase()}</div>
                </div>
              </div>
            </td>
            <td>
              <div style="font-weight: 500;">${p.course}</div>
              <div class="td-sub">${p.college || 'Direct Entry'}</div>
            </td>
            <td>
              <div style="color: #334155;">${p.contactNo}</div>
              <div class="td-sub">${p.email}</div>
            </td>
            <td>
               <span class="badge ${p.method==='ai'?'badge-ai':'badge-manual'}">
                 ${p.method==='ai' 
                   ? '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 7V5a2 2 0 0 1 2-2h2"/><path d="M17 3h2a2 2 0 0 1 2 2v2"/><path d="M21 17v2a2 2 0 0 1-2 2h-2"/><path d="M7 21H5a2 2 0 0 1-2-2v-2"/></svg> AI Scan'
                   : '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg> Manual'
                 }
               </span>
               <div class="td-sub" style="margin-top: 0.25rem;">${p.timestamp}</div>
            </td>
            <td class="td-actions">
              <button onclick="location.href='view_profile.php?id=${p.id}'" class="tbl-action-btn view" title="View"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg></button>
              <button onclick="location.href='admission.php?edit=${p.id}'" class="tbl-action-btn edit" title="Edit"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg></button>
              <button onclick="APP.deleteProfile('${p.id}', () => APP.renderProfiles())" class="tbl-action-btn del" title="Delete"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/><line x1="10" y1="11" x2="10" y2="17"/><line x1="14" y1="11" x2="14" y2="17"/></svg></button>
            </td>
          </tr>
        `).join(''));

        // Mobile Card
        $mobileContainer.html(profiles.map(p => `
          <div class="profile-mobile-card">
            <div class="pmcard-top">
              ${p.studentPhoto 
                ? `<img src="${p.studentPhoto}" class="pmcard-avatar-img">`
                : `<div class="pmcard-avatar-text">${p.studentName[0]}${p.surname[0]}</div>`
              }
              <div class="pmcard-info">
                <div class="pmcard-name">${p.studentName} ${p.surname}</div>
                <div class="pmcard-course">${p.course}</div>
                <span class="badge ${p.method==='ai'?'badge-ai':'badge-manual'}">
                   ${p.method==='ai' ? 'AI' : 'Manual'}
                </span>
              </div>
            </div>
            <div class="pmcard-grid">
              <div class="pmcard-grid-item"><label>Contact</label><span>${p.contactNo}</span></div>
              <div class="pmcard-grid-item"><label>Email</label><span style="font-size: 10px;">${p.email}</span></div>
              <div class="pmcard-grid-item"><label>College</label><span>${p.college || '--'}</span></div>
              <div class="pmcard-grid-item"><label>Date</label><span>${p.timestamp.split(',')[0]}</span></div>
            </div>
            <div class="pmcard-actions">
              <button onclick="location.href='view_profile.php?id=${p.id}'" class="pmcard-btn-view">
                 <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                 View Details
              </button>
              <button onclick="location.href='admission.php?edit=${p.id}'" class="pmcard-btn-edit">
                 <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                 Edit
              </button>
              <button onclick="APP.deleteProfile('${p.id}', () => APP.renderProfiles())" class="pmcard-btn-delete">
                 <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>
              </button>
            </div>
          </div>
        `).join(''));
      });
    };

    APP.initProfiles(); // Standard init
    APP.renderProfiles(); // Initial render
    $('#search-profiles').on('input', APP.renderProfiles);
  });
</script>

<?php include 'includes/footer.php'; ?>
