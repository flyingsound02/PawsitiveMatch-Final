document.addEventListener('DOMContentLoaded', function() {
    const navLinks = document.querySelectorAll('.sidebar-nav ul li a');
    const contentSections = document.querySelectorAll('.content section');
    const viewDisplayModal = document.getElementById('viewModal');
    const viewModalContent = document.getElementById('modalContent');

    const confirmModal = document.getElementById('confirmModal');
    const confirmModalTitle = document.getElementById('confirmModalTitle');
    const confirmModalMessage = document.getElementById('confirmModalMessage');
    const confirmModalConfirmBtn = document.getElementById('confirmModalConfirmBtn');
    const confirmModalCancelBtn = document.getElementById('confirmModalCancelBtn');
    let currentDeleteConfirmCallback = null;

    let isViewModalOpen = false;
    let viewModalRecordId = null;
    let viewModalSectionId = null;

    const primaryKeyMap = {
        'admins': 'admin_id', 'pets': 'pet_id', 'users': 'user_id',
        'adoption_applications': 'application_id', 'contact_messages': 'message_id',
        'pet_behavioral_notes': 'note_id', 'pet_foster_reviews': 'review_id',
        'pet_health_info': 'info_id', 'pet_medical_history': 'record_id',
        'volunteer_applications': 'application_id', 'volunteer_roles': 'role_id'
    };

    function html_escape(str) {
        if (typeof str !== 'string') {
            if (str === null || typeof str === 'undefined') return '';
            try { str = String(str); }
            catch (e) { console.error("Could not convert value to string for HTML escaping:", e); return ''; }
        }
        return str.replace(/[&<>"']/g, match => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[match] || match));
    }

    function activateSection(hash) {
        let targetHash = hash || document.querySelector('.sidebar-nav ul li a')?.getAttribute('href') || '';
        if (!targetHash) return;
        navLinks.forEach(link => link.classList.toggle('active', link.getAttribute('href') === targetHash));
        contentSections.forEach(section => section.style.display = ('#' + section.id === targetHash) ? 'block' : 'none');
    }

    navLinks.forEach(link => link.addEventListener('click', function(e) { e.preventDefault(); window.location.hash = this.getAttribute('href'); }));
    window.addEventListener('hashchange', () => activateSection(window.location.hash));
    activateSection(window.location.hash || document.querySelector('.sidebar-nav ul li a.active')?.getAttribute('href'));

    window.toggleForm = formId => { const form = document.getElementById(formId); if (form) form.style.display = (form.style.display === 'none' || form.style.display === '') ? 'block' : 'none'; };

    function validateForm(form) {
        let isValid = true;
        const feedbackElement = form.querySelector('.validation-feedback') || (() => {
            const div = document.createElement('div'); div.classList.add('validation-feedback'); form.prepend(div); return div;
        })();
        feedbackElement.innerHTML = '';
        form.querySelectorAll('[required]').forEach(input => {
            if (!input.value.trim()) {
                isValid = false; input.classList.add('invalid');
                feedbackElement.innerHTML += `<p>${html_escape(input.previousElementSibling?.textContent || 'Field')} is required.</p>`;
            } else input.classList.remove('invalid');
        });
        form.querySelectorAll('input[type="email"]').forEach(input => {
            if (input.value && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(input.value)) {
                isValid = false; input.classList.add('invalid');
                feedbackElement.innerHTML += `<p>Invalid email format for ${html_escape(input.previousElementSibling?.textContent || 'Email')}.</p>`;
            }
        });
        return isValid;
    }

    document.querySelectorAll('form:not(.in-table-edit-form)').forEach(form => {
        form.addEventListener('submit', function(e) { if (!validateForm(this)) e.preventDefault(); });
    });

    // Auto-hide server-side feedback messages
    const feedbackMessages = document.querySelectorAll('.feedback');
    feedbackMessages.forEach(msg => {
        setTimeout(() => {
            msg.style.transition = 'opacity 0.5s ease-out';
            msg.style.opacity = '0';
            setTimeout(() => {
                msg.remove();
            }, 500);
        }, 5000);
    });

    // Toast Notification Function
    function showToast(message, type = 'success', duration = 5000) {
        const container = document.getElementById('toastNotificationContainer');
        if (!container) {
            console.log(`Toast (${type}): ${message}`);
            if (type === 'error') alert(`Error: ${message}`); // Fallback
            return;
        }

        const toast = document.createElement('div');
        toast.className = `toast-notification ${type}`;
        toast.textContent = message;
        container.appendChild(toast);

        toast.offsetHeight; // Force reflow

        setTimeout(() => {
            toast.classList.add('fade-out');
            toast.addEventListener('transitionend', () => {
                toast.remove();
            });
        }, duration);
    }

    let isSaving = false;
    function triggerAutoSave(editedCellElement) {
        if (isSaving) return;
        const row = editedCellElement.closest('tr');
        if (!row || !row.dataset.id) { console.error("Auto-save: Row or recordId not found for cell:", editedCellElement); return; }
        const recordId = row.dataset.id;
        const sectionId = row.closest('section').id;
        if (!sectionId) { console.error("Auto-save: SectionId not found for cell:", editedCellElement); return; }
        const pkField = primaryKeyMap[sectionId];
        if (!pkField) { console.error(`Auto-save: Primary key not defined for section: ${sectionId}`); return; }

        const actionName = sectionId.replace(/s$/, '');
        const data = { action: `update_${actionName}` };
        data[pkField] = recordId;
        let hasActualDataToSave = false;

        row.querySelectorAll('td[data-editable="true"]').forEach(cell => {
            const fieldName = cell.dataset.field;
            if (!fieldName) return;
            let value;
            const currentInput = cell.querySelector('input, textarea');
            const currentSelect = cell.querySelector('select');
            if (currentInput && currentInput !== currentSelect) value = currentInput.value;
            else if (currentSelect) value = currentSelect.value;
            else value = cell.textContent.trim();
            data[fieldName] = value;
            hasActualDataToSave = true;
        });
        if (sectionId === 'pets') {
            const imageUrlInput = row.querySelector(`.pet-image-url-input[data-pet-id="${recordId}"]`);
            if (imageUrlInput) {
                data['primary_image_url'] = imageUrlInput.value;
                hasActualDataToSave = true;
            }
        }

        // Check if editedCellElement is the image container TD for pets
        const isImageCellContext = sectionId === 'pets' && editedCellElement.querySelector('.pet-image-clickable, .pet-image-url-input');

        if (!hasActualDataToSave && !isImageCellContext) {
             console.log("Auto-save: No actual data to save."); return;
        }
        isSaving = true;
        row.style.opacity = '0.5';
        fetch('admin_dashboard.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: new URLSearchParams(data)
        })
        .then(response => { if (!response.ok) throw new Error(`Network error: ${response.statusText}`); return response.text(); })
        .then(responseText => {
            showToast('Changes saved successfully!', 'success');
            if (isViewModalOpen && viewModalRecordId === recordId && viewModalSectionId === sectionId) {
                window.showDetails(window.currentModalInitialData || null, recordId, sectionId);
            }
        })
        .catch(error => {
            console.error('Auto-save error:', error, 'Data sent:', data);
            showToast('Auto-save failed. See console.', 'error');
        })
        .finally(() => { row.style.opacity = '1'; isSaving = false; });
    }

    document.querySelectorAll('td[data-editable="true"]').forEach(cell => {
        const staticSelect = cell.querySelector('select');
        if (staticSelect && !cell.dataset.staticSelectListenerAttached) {
            staticSelect.addEventListener('change', () => triggerAutoSave(cell));
            cell.dataset.staticSelectListenerAttached = 'true';
        }
        cell.addEventListener('click', function(e) {
            if (this.querySelector('input, textarea') || e.target.tagName === 'SELECT' || this.querySelector('select')) return;
            const originalTextContent = this.textContent.trim();
            const field = this.dataset.field;
            let inputElement;
            const isTextArea = ['description', 'note', 'review', 'allergy_info', 'medication_info'].includes(field);
            if (isTextArea) {
                inputElement = document.createElement('textarea'); inputElement.value = originalTextContent; inputElement.rows = 3;
            } else {
                inputElement = document.createElement('input'); inputElement.value = originalTextContent;
                if (field.includes('date')) {
                    inputElement.type = 'date';
                    try { const date = new Date(originalTextContent); if (!isNaN(date)) inputElement.value = date.toISOString().split('T')[0]; } catch (ex) {}
                } else if (field === 'age' || field.endsWith("_id")) { inputElement.type = 'number'; inputElement.min = "0"; }
                else inputElement.type = 'text';
            }
            inputElement.style.width = '100%'; this.innerHTML = ''; this.appendChild(inputElement); inputElement.focus();
            let blurTimeout;
            inputElement.addEventListener('blur', function() {
                blurTimeout = setTimeout(() => {
                    const parentCell = this.closest('td[data-editable="true"]');
                    parentCell.innerHTML = this.tagName === 'SELECT' ? (this.options[this.selectedIndex]?.text || this.value) : this.value;
                    triggerAutoSave(parentCell);
                }, 100);
            });
            if (inputElement.tagName === 'SELECT') {
                inputElement.addEventListener('change', function() {
                    clearTimeout(blurTimeout);
                    const parentCell = this.closest('td[data-editable="true"]');
                    parentCell.innerHTML = this.options[this.selectedIndex]?.text || this.value;
                    triggerAutoSave(parentCell);
                });
            }
        });
    });

    document.addEventListener('click', function(event) {
        if (event.target.classList.contains('pet-image-clickable')) {
            const petImageElement = event.target;
            const petId = petImageElement.dataset.petId;
            const currentRow = petImageElement.closest('tr');
            if (!currentRow) { console.error("Could not find parent row for pet image."); return; }
            const currentImageUrl = (petImageElement.tagName === 'IMG') ? petImageElement.src : '';
            const newImageUrl = prompt("Enter new image URL:", currentImageUrl);
            if (newImageUrl !== null) {
                const imageUrlInput = currentRow.querySelector(`.pet-image-url-input[data-pet-id="${petId}"]`);
                if (imageUrlInput) {
                    imageUrlInput.value = newImageUrl;
                    if (petImageElement.tagName === 'IMG') {
                        if (newImageUrl.trim() === '') {
                            const addImgDiv = document.createElement('div');
                            addImgDiv.className = 'pet-image-clickable'; addImgDiv.dataset.petId = petId;
                            addImgDiv.style.cssText = 'width:50px; height:50px; border:1px dashed #ccc; display:flex; align-items:center; justify-content:center; cursor:pointer;';
                            addImgDiv.textContent = 'Add Img';
                            petImageElement.parentNode.replaceChild(addImgDiv, petImageElement);
                        } else petImageElement.src = newImageUrl;
                    } else {
                        if (newImageUrl.trim() !== '') {
                            const newImg = document.createElement('img'); newImg.src = newImageUrl;
                            const petNameCell = currentRow.querySelector('td[data-field="name"]');
                            newImg.alt = petNameCell ? petNameCell.textContent : 'Pet Image';
                            newImg.style.cssText = 'width:50px; height:auto; cursor:pointer;';
                            newImg.className = 'pet-image-clickable'; newImg.dataset.petId = petId;
                            petImageElement.parentNode.replaceChild(newImg, petImageElement);
                        }
                    }
                    if (imageUrlInput.closest('td')) triggerAutoSave(imageUrlInput.closest('td'));
                    else console.error("Could not find parent TD for image URL input to trigger save.");
                } else console.error(`Image URL input field not found for pet ID: ${petId}`);
            }
        }
    });

    window.currentModalInitialData = null;
    window.showDetails = function(initialData, recordIdToDisplay, sectionIdToDisplay) {
        let displayData = {};
        let currentSectionId = sectionIdToDisplay, currentRecordId = recordIdToDisplay, pkField = null;
        if (currentSectionId) pkField = primaryKeyMap[currentSectionId];

        if (initialData && (!currentRecordId || !currentSectionId)) {
            window.currentModalInitialData = JSON.parse(JSON.stringify(initialData));
            for (const secId in primaryKeyMap) {
                const tempPkField = primaryKeyMap[secId];
                if (initialData[tempPkField]) {
                    currentSectionId = secId; currentRecordId = initialData[tempPkField]; pkField = tempPkField; break;
                }
            }
            if(!currentSectionId) console.warn("showDetails (legacy): Could not reliably determine sectionId from initialData.");
        } else if (!initialData && currentRecordId && currentSectionId) window.currentModalInitialData = null;

        viewModalSectionId = currentSectionId; viewModalRecordId = currentRecordId;
        const freshEditableData = {};
        if (currentRecordId && currentSectionId) {
            const row = document.querySelector(`section#${currentSectionId} tr[data-id="${currentRecordId}"]`);
            if (row) {
                if(pkField) freshEditableData[pkField] = currentRecordId;
                row.querySelectorAll('td[data-field]').forEach(cell => {
                    const fieldName = cell.dataset.field;
                    if (fieldName) {
                        const currentInput = cell.querySelector('input, textarea');
                        const currentSelect = cell.querySelector('select');
                        if (currentInput && currentInput !== currentSelect) freshEditableData[fieldName] = currentInput.value;
                        else if (currentSelect) freshEditableData[fieldName] = currentSelect.value;
                        else freshEditableData[fieldName] = cell.textContent.trim();
                    }
                });
                if (currentSectionId === 'pets') {
                    const imgInput = row.querySelector(`.pet-image-url-input[data-pet-id="${currentRecordId}"]`);
                    if (imgInput) freshEditableData['primary_image_url'] = imgInput.value;
                }
            } else {
                console.warn(`Modal: Row not found for ${currentSectionId} ID ${currentRecordId}.`);
                if (!window.currentModalInitialData) {
                    viewModalContent.innerHTML = `<p>${html_escape('Error: Could not load data for this record. It might have been deleted.')}</p>`;
                    if (viewDisplayModal) viewDisplayModal.style.display = 'block'; isViewModalOpen = true; return;
                }
            }
        }
        displayData = window.currentModalInitialData ? { ...window.currentModalInitialData, ...freshEditableData } : freshEditableData;
        if (Object.keys(displayData).length === 0 || (pkField && !displayData[pkField])) viewModalContent.innerHTML = `<p>${html_escape('No data available to display.')}</p>`;
        else {
            viewModalContent.innerHTML = '';
            for (const [key, value] of Object.entries(displayData)) {
                if (key === 'action') continue;
                const label = key.replace(/_/g, ' ').replace(/\b\w/g, l => l.toUpperCase());
                viewModalContent.innerHTML += `<p><strong>${html_escape(label)}:</strong> ${html_escape(value)}</p>`;
            }
        }
        if (viewDisplayModal) viewDisplayModal.style.display = 'block'; isViewModalOpen = true;
    };

    window.closeModal = function() {
        if (viewDisplayModal) viewDisplayModal.style.display = 'none';
        viewModalContent.innerHTML = '';
        isViewModalOpen = false; viewModalRecordId = null; viewModalSectionId = null; window.currentModalInitialData = null;
    };

    document.querySelectorAll('.btn-view').forEach(button => {
        button.addEventListener('click', function() {
            const row = this.closest('tr');
            if (!row || !row.dataset.id) { console.error("View Details: Row or record ID not found for button:", this); return; }
            const recordId = row.dataset.id;
            const section = row.closest('section');
            if (!section || !section.id) { console.error("View Details: Section ID not found for button:", this); return; }
            const sectionId = section.id;
            let initialDataFromButton = null;
            if (this.dataset.initialPayload) {
                 try { initialDataFromButton = JSON.parse(this.dataset.initialPayload); }
                 catch(e) { console.error("Failed to parse initial payload from button",e); initialDataFromButton = null; }
            }
            window.currentModalInitialData = initialDataFromButton;
            window.showDetails(initialDataFromButton, recordId, sectionId);
        });
    });

    function showDeleteConfirmModal(message = 'Are you sure you want to proceed?', title = 'Confirm Action', callback) {
        if (!confirmModal || !confirmModalTitle || !confirmModalMessage || !confirmModalConfirmBtn || !confirmModalCancelBtn) {
            console.error('Confirmation modal elements not found!');
            if (window.confirm(message)) {
                if (typeof callback === 'function') callback();
            }
            return;
        }
        confirmModalTitle.textContent = title;
        confirmModalMessage.textContent = message; // Text content is fine, no HTML here
        currentDeleteConfirmCallback = callback;
        confirmModal.style.display = 'flex';
    }

    function hideDeleteConfirmModal() {
        if (confirmModal) confirmModal.style.display = 'none';
        currentDeleteConfirmCallback = null;
    }

    if (confirmModalConfirmBtn) {
        confirmModalConfirmBtn.addEventListener('click', () => {
            if (typeof currentDeleteConfirmCallback === 'function') currentDeleteConfirmCallback();
            hideDeleteConfirmModal();
        });
    }

    if (confirmModalCancelBtn) {
        confirmModalCancelBtn.addEventListener('click', () => hideDeleteConfirmModal());
    }
  
    document.querySelectorAll('form').forEach(form => {
        const actionInput = form.querySelector('input[name="action"]');
        if (actionInput && actionInput.value.startsWith('delete_')) {
            const submitButton = form.querySelector('button[type="submit"]');
            if (submitButton && submitButton.getAttribute('onclick')?.includes('confirm(')) {
                submitButton.removeAttribute('onclick');
            }
            form.addEventListener('submit', function(event) {
                event.preventDefault();
                let itemType = 'this item';
                const sectionId = form.closest('section')?.id;
                if (sectionId) itemType = sectionId.replace(/_/g, ' ').replace(/s$/, '');
                let specificItemName = "";
                const nameCell = form.closest('tr')?.querySelector('td[data-field="name"]'); // Common field for name
                if(nameCell) specificItemName = nameCell.textContent;
                // For forms not in a row, or if name isn't in a 'name' field:
                if(!specificItemName) {
                    const idInput = form.querySelector('input[type="hidden"][name$="_id"]') || form.querySelector('input[type="hidden"][name="id"]');
                    if(idInput) specificItemName = `ID ${idInput.value}`;
                }
                const message = `Are you sure you want to delete this ${itemType}${specificItemName ? ` (${html_escape(specificItemName)})` : ''}? This action cannot be undone.`;
                showDeleteConfirmModal(message, 'Confirm Deletion', () => form.submit() );
            });
        }
    });
  
    document.querySelectorAll('th').forEach(header => {
        header.addEventListener('click', function() {
            const table = this.closest('table'); const index = Array.from(this.parentNode.children).indexOf(this);
            const rows = Array.from(table.querySelectorAll('tbody tr')); if (rows.length === 0) return;
            const isNumeric = !isNaN(parseFloat(rows[0].children[index]?.textContent));
            rows.sort((a, b) => {
                let valA = a.children[index]?.textContent.trim(); let valB = b.children[index]?.textContent.trim();
                if (isNumeric) { valA = parseFloat(valA) || 0; valB = parseFloat(valB) || 0; return valA - valB; }
                else return (valA || '').localeCompare(valB || '');
            });
            if (this.dataset.sort === 'asc') { rows.reverse(); this.dataset.sort = 'desc'; }
            else { this.dataset.sort = 'asc'; }
            table.querySelector('tbody').append(...rows);
        });
    });
  
    document.querySelectorAll('.table-responsive-wrapper').forEach(wrapper => {
        const searchInput = document.createElement('input'); searchInput.type = 'text';
        searchInput.placeholder = 'Search table...'; searchInput.classList.add('table-search');
        wrapper.prepend(searchInput);
        searchInput.addEventListener('input', function() {
            const query = this.value.toLowerCase(); const table = wrapper.querySelector('table');
            table.querySelectorAll('tbody tr').forEach(row => {
                row.style.display = row.textContent.toLowerCase().includes(query) ? '' : 'none';
            });
        });
    });
});