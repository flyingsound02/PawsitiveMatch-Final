document.addEventListener('DOMContentLoaded', () => {
    const feedbackAlert = document.getElementById('adoption-feedback-alert');
    if (feedbackAlert) {
        setTimeout(function() {
            feedbackAlert.style.display = 'none';
        }, 5000); 
    }

    // Modal elements
    const animalDetailsModal = document.getElementById('animal-details-modal');
    const petListingContainer = document.getElementById('pet-listing-container'); // Define earlier

    // Close buttons within modals
    const allCloseButtons = document.querySelectorAll('.modal .close-button');

    // Function to fetch pet details via AJAX
    function fetchPetDetails(petId, callback) {
        fetch(`fetch_pet_details.php?pet_id=${petId}`)
            .then(response => response.json())
            .then(data => {
                if (data.error) {
                    console.error('Error fetching pet details:', data.error);
                    callback(null);
                } else {
                    callback(data);
                }
            })
            .catch(error => {
                console.error('Fetch error:', error);
                callback(null);
            });
    }

    // Function to open animal details modal
    function openAnimalDetailsModal(cardData) {
        if (animalDetailsModal) {
            // Populate basic card data immediately
            const modalPetNameDisplay = animalDetailsModal.querySelector('#modal-pet-name');
            const modalPetBreed = animalDetailsModal.querySelector('#modal-pet-breed');
            const modalInputPetId = animalDetailsModal.querySelector('#modal-input-pet-id');
            const modalAdoptPetNameSpan = animalDetailsModal.querySelector('#modal-adopt-pet-name');

            if (modalPetNameDisplay) modalPetNameDisplay.textContent = cardData.name || 'Details not available';
            if (modalPetBreed) modalPetBreed.textContent = cardData.info || '';
            if (modalInputPetId) modalInputPetId.value = cardData.petId || '';
            if (modalAdoptPetNameSpan) {
                modalAdoptPetNameSpan.textContent = cardData.name && cardData.name !== 'Unknown Pet' ? cardData.name : '';
            }

            // Fetch additional details from server
            fetchPetDetails(cardData.petId, (petDetails) => {
                console.log('Fetched Pet Details:', JSON.stringify(petDetails, null, 2));
                if (petDetails) {
                    if (modalPetNameDisplay) modalPetNameDisplay.textContent = petDetails.name || 'N/A';
                    if (modalPetBreed) modalPetBreed.textContent = petDetails.breed || 'N/A';
                    if (modalAdoptPetNameSpan) modalAdoptPetNameSpan.textContent = petDetails.name || 'N/A';

                    // Populate images
                    const modalPrimaryImage = animalDetailsModal.querySelector('#modal-primary-image');
                    console.log('Data - Primary Image URL:', petDetails.primary_image_url);
                    console.log('Element - #modal-primary-image:', modalPrimaryImage);
                    if (modalPrimaryImage) modalPrimaryImage.style.backgroundImage = petDetails.primary_image_url ? `url('${petDetails.primary_image_url}')` : 'none';

                    const modalSecondaryImage1 = animalDetailsModal.querySelector('#modal-secondary-image-1');
                    console.log('Data - Secondary Image URL 1:', petDetails.secondary_image_url_1);
                    console.log('Element - #modal-secondary-image-1:', modalSecondaryImage1);
                    if (modalSecondaryImage1) modalSecondaryImage1.style.backgroundImage = petDetails.secondary_image_url_1 ? `url('${petDetails.secondary_image_url_1}')` : 'none';

                    const modalSecondaryImage2 = animalDetailsModal.querySelector('#modal-secondary-image-2');
                    console.log('Data - Secondary Image URL 2:', petDetails.secondary_image_url_2);
                    console.log('Element - #modal-secondary-image-2:', modalSecondaryImage2);
                    if (modalSecondaryImage2) modalSecondaryImage2.style.backgroundImage = petDetails.secondary_image_url_2 ? `url('${petDetails.secondary_image_url_2}')` : 'none';

                    // Populate pet details
                    console.log('Data - Name:', petDetails.name); 
                    console.log('Element - #modal-pet-name:', modalPetNameDisplay); 

                    console.log('Data - Breed (for header):', petDetails.breed);
                    console.log('Element - #modal-pet-breed:', modalPetBreed);

                    const modalPetDescription = animalDetailsModal.querySelector('#modal-pet-description');
                    console.log('Data - Description:', petDetails.description);
                    console.log('Element - #modal-pet-description:', modalPetDescription);
                    if (modalPetDescription) modalPetDescription.textContent = petDetails.description || 'N/A';

                    const modalPetSpecies = animalDetailsModal.querySelector('#modal-pet-species');
                    console.log('Data - Species:', petDetails.species);
                    console.log('Element - #modal-pet-species:', modalPetSpecies);
                    if (modalPetSpecies) modalPetSpecies.textContent = petDetails.species || 'N/A';

                    const modalPetAge = animalDetailsModal.querySelector('#modal-pet-age');
                    console.log('Data - Age:', petDetails.age);
                    console.log('Element - #modal-pet-age:', modalPetAge);
                    if (modalPetAge) modalPetAge.textContent = petDetails.age ? petDetails.age + ' years' : 'N/A';

                    const modalPetGender = animalDetailsModal.querySelector('#modal-pet-gender');
                    console.log('Data - Gender:', petDetails.gender);
                    console.log('Element - #modal-pet-gender:', modalPetGender);
                    if (modalPetGender) modalPetGender.textContent = petDetails.gender || 'N/A';

                    const modalPetSize = animalDetailsModal.querySelector('#modal-pet-size');
                    console.log('Data - Size:', petDetails.size);
                    console.log('Element - #modal-pet-size:', modalPetSize);
                    if (modalPetSize) modalPetSize.textContent = petDetails.size || 'N/A';

                    const modalPetStatus = animalDetailsModal.querySelector('#modal-pet-status');
                    console.log('Data - Adoption Status:', petDetails.adoption_status);
                    console.log('Element - #modal-pet-status:', modalPetStatus);
                    if (modalPetStatus) modalPetStatus.textContent = petDetails.adoption_status || 'N/A';

                    const modalPetBreedDetail = animalDetailsModal.querySelector('#modal-pet-breed-detail');
                    console.log('Data - Breed (for detail list):', petDetails.breed);
                    console.log('Element - #modal-pet-breed-detail:', modalPetBreedDetail);
                    if (modalPetBreedDetail) modalPetBreedDetail.textContent = petDetails.breed || 'N/A';

                    // Populate vaccination records
                    const vaccinationTableBody = animalDetailsModal.querySelector('#modal-vaccination-records');
                    console.log('Element - #modal-vaccination-records:', vaccinationTableBody);
                    if (vaccinationTableBody) {
                        vaccinationTableBody.innerHTML = ''; // Clear previous
                        if (petDetails.vaccinations && petDetails.vaccinations.length > 0) {
                            console.log('Data - Vaccinations:', petDetails.vaccinations);
                            petDetails.vaccinations.forEach((vacc, index) => {
                                try {
                                    console.log(`Processing vaccination [${index}]:`, vacc);
                                    if (vacc && typeof vacc === 'object') {
                                        const row = document.createElement('tr');
                                        row.className = 'border-t border-t-[#e7d6d0]';
                                        row.innerHTML = `
                                            <td class="h-[72px] px-4 py-2 w-[400px] text-[#1b110e] text-sm font-normal leading-normal">${vacc.vaccine_name || 'N/A'}</td>
                                            <td class="h-[72px] px-4 py-2 w-[400px] text-[#99624d] text-sm font-normal leading-normal">${vacc.administration_date || 'N/A'}</td>
                                            <td class="h-[72px] px-4 py-2 w-[400px] text-[#99624d] text-sm font-normal leading-normal">${vacc.administered_by || 'N/A'}</td>
                                        `;
                                        vaccinationTableBody.appendChild(row);
                                    } else {
                                        console.warn(`Skipping invalid vaccination record at index [${index}]:`, vacc);
                                    }
                                } catch (e) {
                                    console.error(`Error processing vaccination at index [${index}]:`, vacc, e);
                                }
                            });
                        } else {
                            console.log('No vaccination records found.');
                            vaccinationTableBody.innerHTML = '<tr><td colspan="3" class="h-[72px] px-4 py-2 text-[#99624d] text-sm font-normal leading-normal">No vaccination records available.</td></tr>';
                        }
                    }

                    // Populate health info
                    const modalAllergyInfo = animalDetailsModal.querySelector('#modal-allergy-info');
                    console.log('Data - Allergy Info:', petDetails.allergy_info);
                    console.log('Element - #modal-allergy-info:', modalAllergyInfo);
                    if (modalAllergyInfo) modalAllergyInfo.textContent = petDetails.allergy_info || 'N/A';

                    const modalMedicationInfo = animalDetailsModal.querySelector('#modal-medication-info');
                    console.log('Data - Medication Info:', petDetails.medication_info);
                    console.log('Element - #modal-medication-info:', modalMedicationInfo);
                    if (modalMedicationInfo) modalMedicationInfo.textContent = petDetails.medication_info || 'N/A';

                    // Populate Behavioral Notes
                    const behavioralNotesContent = animalDetailsModal.querySelector('#behavioral-notes-content');
                    console.log('Element - #behavioral-notes-content:', behavioralNotesContent);
                    if (behavioralNotesContent) {
                        behavioralNotesContent.innerHTML = ''; // Clear previous
                        if (petDetails.behavioral_notes && petDetails.behavioral_notes.length > 0) {
                            console.log('Data - Behavioral Notes:', petDetails.behavioral_notes);
                            petDetails.behavioral_notes.forEach((note, index) => {
                                try {
                                    console.log(`Processing behavioral note [${index}]:`, note);
                                    if (note && typeof note === 'object') {
                                        const noteElement = document.createElement('div');
                                        noteElement.className = 'mb-4 p-3 bg-gray-50 rounded-lg shadow';
                                        noteElement.innerHTML = `
                                            <p class="font-semibold text-gray-700">Date: ${note.recorded_date ? new Date(note.recorded_date).toLocaleDateString() : 'N/A'}</p>
                                            <p class="text-sm text-gray-500 mb-1">Recorded by: ${note.recorded_by || 'N/A'}</p>
                                            <p class="text-gray-600">${note.note || 'N/A'}</p>
                                        `;
                                        behavioralNotesContent.appendChild(noteElement);
                                    } else {
                                        console.warn(`Skipping invalid behavioral note record at index [${index}]:`, note);
                                    }
                                } catch (e) {
                                    console.error(`Error processing behavioral note at index [${index}]:`, note, e);
                                }
                            });
                        } else {
                            console.log('No behavioral notes found.');
                            behavioralNotesContent.innerHTML = '<p class="text-gray-500">No behavioral notes available.</p>';
                        }
                    }

                    // Populate Foster Reviews
                    const fosterReviewsContent = animalDetailsModal.querySelector('#foster-reviews-content');
                    console.log('Element - #foster-reviews-content:', fosterReviewsContent);
                    if (fosterReviewsContent) {
                        fosterReviewsContent.innerHTML = ''; // Clear previous
                        if (petDetails.foster_reviews && petDetails.foster_reviews.length > 0) {
                            console.log('Data - Foster Reviews:', petDetails.foster_reviews);
                            petDetails.foster_reviews.forEach((review, index) => {
                                try {
                                    console.log(`Processing foster review [${index}]:`, review);
                                    if (review && typeof review === 'object') {
                                        const reviewElement = document.createElement('div');
                                        reviewElement.className = 'mb-4 p-3 bg-gray-50 rounded-lg shadow';
                                        reviewElement.innerHTML = `
                                            <p class="font-semibold text-gray-700">Reviewer: ${review.reviewer_name || 'N/A'}</p>
                                            <p class="text-sm text-gray-500 mb-1">Date: ${review.review_date ? new Date(review.review_date).toLocaleDateString() : 'N/A'}</p>
                                            <p class="text-gray-600">${review.review || 'N/A'}</p>
                                        `;
                                        fosterReviewsContent.appendChild(reviewElement);
                                    } else {
                                        console.warn(`Skipping invalid foster review record at index [${index}]:`, review);
                                    }
                                } catch (e) {
                                    console.error(`Error processing foster review at index [${index}]:`, review, e);
                                }
                            });
                        } else {
                            console.log('No foster reviews found.');
                            fosterReviewsContent.innerHTML = '<p class="text-gray-500">No foster reviews available.</p>';
                        }
                    }
                }
            });

            animalDetailsModal.style.display = 'block';
            document.body.style.overflow = 'hidden';
        }
    }

    // Function to close modals
    function closeModal(modal) {
        if (modal) {
            modal.style.display = 'none';
            document.body.style.overflow = '';

            if (modal.id === 'animal-details-modal') {
                const adoptionForm = modal.querySelector('#adoption-application-form');
                if (adoptionForm) {
                    const nameInput = adoptionForm.querySelector('[name="applicant_name"]');
                    const emailInput = adoptionForm.querySelector('[name="applicant_email"]');
                    const phoneInput = adoptionForm.querySelector('[name="applicant_phone"]');
                    const addressInput = adoptionForm.querySelector('[name="applicant_address"]');
                    const messageInput = adoptionForm.querySelector('[name="application_message"]');

                    if (nameInput) nameInput.value = '';
                    if (emailInput) emailInput.value = '';
                    if (phoneInput) phoneInput.value = '';
                    if (addressInput) addressInput.value = '';
                    if (messageInput) messageInput.value = '';
                }
            }
        }
    }

    // Function to initialize "View Details" button listeners
    function initializeViewDetailsButtons() {
        if (!petListingContainer) {
            return;
        }
        const currentViewDetailsButtons = petListingContainer.querySelectorAll('.view-details-button');
        currentViewDetailsButtons.forEach(button => {
            if (button.dataset.listenerAttached === 'true') return;

            button.addEventListener('click', (event) => {
                const card = event.target.closest('.pet-card');
                if (card) {
                    const petNameElem = card.querySelector('.pet-name');
                    const petInfoElem = card.querySelector('.pet-info');
                    const petId = card.dataset.petId;
                    const cardData = {
                        petId: petId,
                        name: petNameElem ? petNameElem.textContent : 'Unknown Pet',
                        info: petInfoElem ? petInfoElem.textContent : 'No info available',
                    };
                    openAnimalDetailsModal(cardData);
                }
            });
            button.dataset.listenerAttached = 'true';
        });
    }

    // Initial call for View Details buttons on PHP-loaded cards
    if (petListingContainer) {
       initializeViewDetailsButtons();
    }

    // Event listeners for closing modals
    allCloseButtons.forEach(button => {
        button.addEventListener('click', (event) => {
            const modalToClose = event.target.closest('.modal');
            closeModal(modalToClose);
        });
    });

    window.addEventListener('click', (event) => {
        if (event.target === animalDetailsModal) {
            closeModal(animalDetailsModal);
        }
    });

    // Tab switching logic for animal details modal
    const modalTabs = document.querySelectorAll('.modal .tab'); // Select tabs specifically within the modal
    const modalTabContentPanes = document.querySelectorAll('.modal .tab-content-pane');

    modalTabs.forEach(tab => {
        tab.addEventListener('click', function(event) {
            event.preventDefault();

            // Remove 'active' class from all tabs and content panes within the modal
            modalTabs.forEach(t => t.classList.remove('active'));

            modalTabContentPanes.forEach(pane => pane.classList.remove('active'));

            // Add 'active' class to the clicked tab
            this.classList.add('active');

            // Add 'active' class to the corresponding content pane
            const targetPaneId = this.dataset.tabTarget; 
            const targetPane = document.querySelector(targetPaneId); 
            if (targetPane) {
                targetPane.classList.add('active');
            }
        });
    });

    // --- Filtering Logic ---
    const speciesFilter = document.getElementById('filter-species');
    const sizeFilter = document.getElementById('filter-size');
    const genderFilter = document.getElementById('filter-gender');
    const breedFilter = document.getElementById('filter-breed');

    function fetchFilteredPets() { 
        const species = speciesFilter ? speciesFilter.value : '';
        const size = sizeFilter ? sizeFilter.value : '';
        const gender = genderFilter ? genderFilter.value : '';
        const breed = breedFilter ? breedFilter.value : '';

        let queryString = 'adopt.php?action=filter_pets';
        if (species) queryString += '&species=' + encodeURIComponent(species);
        if (size) queryString += '&size=' + encodeURIComponent(size);
        if (gender) queryString += '&gender=' + encodeURIComponent(gender);
        if (breed) queryString += '&breed=' + encodeURIComponent(breed);

        if (!petListingContainer) {
            console.error("petListingContainer not found, cannot fetch or render pets.");
            return;
        }

        fetch(queryString)
            .then(response => {
                if (!response.ok) {
                    throw new Error('Network response was not ok: ' + response.statusText);
                }
                return response.json();
            })
            .then(data => {
                if (data.error) {
                    console.error('Error from server:', data.error);
                    petListingContainer.innerHTML = '<p class="text-red-500">Error loading pets: ' + data.error + '</p>';
                    return;
                }
                renderPets(data);
            })
            .catch(error => {
                console.error('Fetch error:', error);
                petListingContainer.innerHTML = '<p class="text-red-500">Failed to load pets. ' + error.message + '</p>';
            });
    }

    // Add event listeners for all filters
    if (speciesFilter) speciesFilter.addEventListener('change', fetchFilteredPets);
    if (sizeFilter) sizeFilter.addEventListener('change', fetchFilteredPets);
    if (genderFilter) genderFilter.addEventListener('change', fetchFilteredPets);
    if (breedFilter) breedFilter.addEventListener('change', fetchFilteredPets);

    function renderPets(pets) {
        petListingContainer.innerHTML = ''; // Clear existing pets

        if (pets.length === 0) {
            petListingContainer.innerHTML = '<p>No pets found matching your criteria.</p>';
            return;
        }

        pets.forEach(pet => {
            const petCardHTML = `
                <div class="pet-card" data-pet-id="${pet.pet_id}">
                  <div
                    class="pet-image"
                    style="background-image: url('${pet.primary_image_url ? pet.primary_image_url : 'images/placeholder-image.png'}');"
                  ></div>
                  <div class="pet-card-content">
                      <div class="pet-card-text-info">
                          <p class="pet-name">${pet.name || 'N/A'}</p>
                          <p class="pet-info">${pet.breed || 'N/A'}</p>
                          <p class="pet-info">${pet.age ? pet.age + ' years' : 'N/A'}</p>
                      </div>
                      <button class="view-details-button">View Details</button>
                  </div>
                </div>
            `;
            petListingContainer.insertAdjacentHTML('beforeend', petCardHTML);
        });

        initializeViewDetailsButtons(); 
    }
});