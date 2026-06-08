/* ========================================
   KERJASAMA - Page Specific JavaScript
   ======================================== */

document.addEventListener('DOMContentLoaded', function() {
  initModals();
  initCheckboxes();
  initDropdowns();
  initFormInteractions();
});

/**
 * Initialize Modal Functionality
 */
function initModals() {
  // Get all modal triggers
  const btnBulkDelete = document.getElementById('btnBulkDelete');
  const btnImport = document.getElementById('btnImport');
  const deleteButtons = document.querySelectorAll('.btn-delete');
  
  // Modal elements
  const modalSelectFirst = document.getElementById('modalSelectFirst');
  const modalDelete = document.getElementById('modalDelete');
  const modalImport = document.getElementById('modalImport');
  
  // Bulk delete button
  if (btnBulkDelete) {
    btnBulkDelete.addEventListener('click', function() {
      const checkedBoxes = document.querySelectorAll('.row-checkbox:checked');
      if (checkedBoxes.length === 0) {
        openModal(modalSelectFirst);
      } else {
        openModal(modalDelete);
      }
    });
  }
  
  // Import button
  if (btnImport) {
    btnImport.addEventListener('click', function() {
      openModal(modalImport);
    });
  }
  
  // Individual delete buttons
  deleteButtons.forEach(function(btn) {
    btn.addEventListener('click', function() {
      openModal(modalDelete);
    });
  });
  
  // Close modal functionality
  document.querySelectorAll('.modal-close, .modal-close-btn, .modal-backdrop').forEach(function(el) {
    el.addEventListener('click', function() {
      closeAllModals();
    });
  });
}

function openModal(modal) {
  if (modal) {
    modal.classList.add('active');
    document.body.style.overflow = 'hidden';
  }
}

function closeAllModals() {
  document.querySelectorAll('.modal').forEach(function(modal) {
    modal.classList.remove('active');
  });
  document.body.style.overflow = '';
}

/**
 * Initialize Checkbox Functionality
 */
function initCheckboxes() {
  const checkAll = document.getElementById('checkAll');
  const rowCheckboxes = document.querySelectorAll('.row-checkbox');
  
  if (checkAll) {
    checkAll.addEventListener('change', function() {
      rowCheckboxes.forEach(function(checkbox) {
        checkbox.checked = checkAll.checked;
      });
    });
  }
  
  rowCheckboxes.forEach(function(checkbox) {
    checkbox.addEventListener('change', function() {
      const allChecked = Array.from(rowCheckboxes).every(cb => cb.checked);
      const someChecked = Array.from(rowCheckboxes).some(cb => cb.checked);
      
      if (checkAll) {
        checkAll.checked = allChecked;
        checkAll.indeterminate = someChecked && !allChecked;
      }
    });
  });
}

/**
 * Initialize Dropdown Functionality
 */
function initDropdowns() {
  const selectWrappers = document.querySelectorAll('.form-select-wrapper');
  
  selectWrappers.forEach(function(wrapper) {
    const trigger = wrapper.querySelector('.form-control');
    const dropdown = wrapper.querySelector('.form-select-dropdown');
    const options = wrapper.querySelectorAll('.form-select-option');
    
    if (trigger && dropdown) {
      trigger.addEventListener('click', function(e) {
        e.stopPropagation();
        wrapper.classList.toggle('active');
      });
      
      options.forEach(function(option) {
        option.addEventListener('click', function() {
          trigger.value = option.textContent;
          options.forEach(opt => opt.classList.remove('selected'));
          option.classList.add('selected');
          wrapper.classList.remove('active');
        });
      });
    }
  });
  
  // Close dropdowns when clicking outside
  document.addEventListener('click', function() {
    selectWrappers.forEach(function(wrapper) {
      wrapper.classList.remove('active');
    });
  });
}

/**
 * Initialize Form Interactions
 */
function initFormInteractions() {
  // Radio button interactions for Pihak selection
  const radioUnits = document.querySelectorAll('input[name="pihak1_dari"]');
  radioUnits.forEach(function(radio) {
    radio.addEventListener('change', function() {
      updatePihakDropdown(this.value, 'pihak1');
    });
  });
  
  // Add Penanggung Jawab button
  const btnTambahPJ = document.querySelectorAll('.btn-tambah-pj');
  btnTambahPJ.forEach(function(btn) {
    btn.addEventListener('click', function() {
      addPenanggungJawab(this);
    });
  });
  
  // Ambil dari Kontak button
  const btnAmbilKontak = document.querySelectorAll('.btn-ambil-kontak');
  btnAmbilKontak.forEach(function(btn) {
    btn.addEventListener('click', function() {
      openKontakModal();
    });
  });
}

function updatePihakDropdown(value, pihak) {
  // This would update the dropdown options based on Unit/Mitra selection
  console.log('Updating dropdown for', pihak, 'with value', value);
}

function addPenanggungJawab(button) {
  // Clone the PJ section and add it before the button
  const pjContainer = button.closest('.form-card-body');
  const pjSections = pjContainer.querySelectorAll('.pj-section');
  const lastPJ = pjSections[pjSections.length - 1];
  
  if (lastPJ) {
    const newPJ = lastPJ.cloneNode(true);
    const newNumber = pjSections.length + 1;
    
    // Update title
    const title = newPJ.querySelector('.pj-title');
    if (title) {
      title.textContent = 'Penanggung Jawab ' + newNumber;
    }
    
    // Add delete button if not exists
    if (!newPJ.querySelector('.btn-hapus-pj')) {
      const deleteBtn = document.createElement('button');
      deleteBtn.className = 'btn-hapus-pj';
      deleteBtn.innerHTML = '<i data-lucide="trash-2"></i> Hapus';
      deleteBtn.addEventListener('click', function() {
        newPJ.remove();
      });
      newPJ.insertBefore(deleteBtn, newPJ.firstChild);
    }
    
    // Clear input values
    newPJ.querySelectorAll('input, textarea').forEach(function(input) {
      input.value = '';
    });
    
    button.parentNode.insertBefore(newPJ, button);
    
    // Re-initialize Lucide icons
    if (typeof lucide !== 'undefined') {
      lucide.createIcons();
    }
  }
}

function openKontakModal() {
  const modalKontak = document.getElementById('modalKontak');
  if (modalKontak) {
    openModal(modalKontak);
  } else {
    alert('Tidak ada kontak tersedia');
  }
}
