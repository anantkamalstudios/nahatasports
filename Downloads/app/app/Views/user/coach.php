<?= $this->extend('layouts/frontend_main') ?>
<?= $this->section('content') ?>


<style>
    /* Ground Card */
    .ground-card {
        background-color: #666;
        color: white;
        padding: 15px;
        border-radius: 10px;
        margin-bottom: 20px;
        cursor: pointer;
        transition: transform 0.3s ease;
        position: relative;
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
    }


    .ground-card:hover {
        transform: translateY(-5px);
    }


    /* Batch Card */
    .batch-card {
        display: flex;
        align-items: center;
        padding: 15px;
        border-radius: 10px;
        margin-bottom: 15px;
        background: white;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        transition: transform 0.3s ease;
        cursor: pointer;
        position: relative;
    }


    .batch-card:hover {
        transform: translateY(-5px);
    }


    .batch-card .sport-image {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        margin-right: 15px;
        object-fit: cover;
        background-color: #f0f0f0;
    }


    .batch-card .recommended-badge {
        position: absolute;
        top: -10px;
        left: -10px;
        background-color: #322d77;
        color: white;
        padding: 3px 10px;
        border-radius: 10px;
        font-size: 0.8rem;
        font-weight: bold;
    }


    .batch-card .details {
        flex-grow: 1;
    }


    .batch-card .details h6 {
        margin-top: 17px;
        font-size: 1rem;
        font-weight: bold;
        color: #322d77;
    }


    .batch-card .details p {
        margin: -1px 0 0;
        font-size: 0.9rem;
        color: #666;
    }


    .batch-card .price-tag {
        /* font-size: 1.1rem; */
        /* font-weight: bold; */
        /* margin-left: 10px; */
    }


    .batch-card .date-tag {
        font-size: 0.8rem;
        color: #757575;
        margin-left: 10px;
    }


    .batch-card .book-now-btn {
        padding: 8px 15px;
        background: linear-gradient(90deg, #4a90e2, #63b8ff);
        color: white;
        border: none;
        border-radius: 20px;
        cursor: pointer;
        font-size: 0.9rem;
        transition: background 0.3s ease, transform 0.2s ease;
    }


    .batch-card .book-now-btn:hover {
        background: linear-gradient(90deg, #357abd, #4dabf7);
        transform: scale(1.05);
    }


    /* Coach Card */
    .coach-card .coach-image {
        width: 100px;
        height: 100px;
        border-radius: 50%;
        object-fit: cover;
        margin-bottom: 10px;
    }


    /* Left Panel Styling */
    .left-panel {
        padding: 0 15px;
    }


    .left-panel h4 {
        margin-bottom: 20px;
        font-weight: bold;
    }


    /* Hide default lists, show dynamically */
    .sports-list,
    .batches-list {
        display: none;
    }


    .sport-btn {
        margin-right: 10px;
        display: inline-block;
    }


    .sonu {
        text-align: left;
    }


    .sport-btn span {
        display: block;
        width: 100%;
        text-align: center;
        font-size: 14px;
        /* optional */
    }



    .sport-btn.active {
        border: 2px solid #322d77;
        background-color: #e0e7ff;
        border-radius: 2px;
    }

    .sport-btn.active img {
        border: 2px solid #322d77;
        box-shadow: 0 0 5px rgba(50, 45, 119, 0.5);
    }

    .sport-btn.active span {
        color: #322d77;
        font-weight: bold;
    }

    /* Responsive Adjustments */
    @media (max-width: 768px) {
        .ground-card {
            margin-bottom: 15px;
        }


        .batch-card {
            flex-direction: row;
            text-align: center;
            padding: 10px;
        }


        .batch-card .sport-image {
            margin-bottom: 10px;
            margin-right: 0;
        }


        .batch-card .book-now-btn {
            width: 100%;
            margin-top: 10px;
        }


        .coach-card .coach-image {
            width: 80px;
            height: 80px;
        }
    }
    
    .coach-image {
    border: 3px solid #fff;
    box-shadow: 0 4px 10px rgba(0,0,0,0.1);
}

.card-body p {
    font-size: 0.95rem;
    margin-bottom: 6px;
}

.bio-text.expanded {
    max-height: none !important;
}

.read-more {
    cursor: pointer;
}
@media (max-width: 576px) {
.d-flex {
    flex-direction: row;
    gap: 10px !important;
}
}
</style>


<section class="py-5" aria-label="Nahata Sports Complex Section">
    <div class="container">
        <h1 class="text-center mb-5 fw-bold" role="heading" aria-level="1">Nahata Sports Complex</h1>
        <div class="row">
            <!-- LEFT: Grounds, Sports, and Batches -->
            <div class="col-md-5 mb-4 left-panel">
                <h4 class="fw-bold mb-4" role="heading" aria-level="2">Select a Ground</h4>


                <?php
                // Group sports by ground for initial display
                $groupedSports = [];
                foreach ($sports as $sport) {
                    $groupedSports[$sport['ground']][] = $sport;
                }
                ?>


                <?php foreach ($groupedSports as $ground => $sportsInGround): ?>
                    <div class="mb-3">
                        <div class="ground-card" data-ground="<?= esc($ground) ?>"
                            aria-label="Select <?= esc($ground) ?> ground"
                            style="background-image: url('<?= base_url('uploads/sports/1752496075_671a1f967f6df45d1f2b.png') ?>');">
                            <h5 class="mb-0"><?= esc($ground) ?></h5>
                        </div>
                        <div class="sports-list mt-2" data-ground-sports="<?= esc($ground) ?>" style="display:none;"
                            aria-live="polite"></div>
                        <div class="batches-list mt-2" data-ground-batches="<?= esc($ground) ?>" style="display:none;"
                            aria-live="polite"></div>
                    </div>
                <?php endforeach; ?>
            </div>


            <!-- RIGHT: Coaches -->
            <div class="col-md-7">
                <h4 class="fw-bold mb-4 text-center" role="heading" aria-level="2">Details </h4>
                <div id="coaches-list" class="row g-4" aria-live="polite">
                    <p class="text-muted text-center">Please select a batch to see available coaches.</p>
                </div>
            </div>
        </div>
    </div>
</section>


<script>
    const groupedSports = <?= json_encode($groupedSports, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
    const allBatches = <?= json_encode($batches, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
    const allCoaches = <?= json_encode($coaches, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;

//     document.addEventListener('DOMContentLoaded', () => {
//         const groundCards = document.querySelectorAll('.ground-card');

//         groundCards.forEach(groundCard => {
//             groundCard.addEventListener('click', () => {
//                 const ground = groundCard.getAttribute('data-ground');

//                 // Reset UI
//                 resetSportsAndBatches();
//                 resetCoachesList();

//                 // Show sports list container for selected ground
//                 const sportsDiv = document.querySelector(
//                     `.sports-list[data-ground-sports="${ground}"]`);
//                 sportsDiv.style.display = 'block';

//                 // Clear old sports buttons
//                 sportsDiv.innerHTML = '';

//                 // Create image-only buttons for sports
//                 groupedSports[ground].forEach(sport => {
//                     const btn = document.createElement('button');
//                     // btn.className = 'btn btn-outline-primary sport-btn mb-2 p-0 border-0';
//                     btn.className = 'btn sport-btn mb-2 p-0 border-0';

//                     const img = document.createElement('img');
//                     img.src =
//                         `public/uploads/sports/${sport.image}`;
//                     img.alt = `${sport.sport_name} Image`;
//                     img.style.width = '80px';
//                     img.style.height = '80px';
//                     img.style.objectFit = 'cover';
//                     img.classList.add('rounded');

//                     const name = document.createElement('span');
//                     name.textContent = sport.sport_name;
//                     name.className = 'mt-2 text-center';


//                     btn.appendChild(img);
//                     btn.appendChild(name);

//                     btn.dataset.sportId = sport.id;
//                     btn.dataset.ground = ground;
//                     btn.dataset.image = sport.image;
//                     btn.setAttribute('aria-label', `Select ${sport.sport_name} sport`);

//                     sportsDiv.appendChild(btn);
//                 });

//                 // Highlight selected ground
//                 groundCards.forEach(card => card.classList.remove('active'));
//                 groundCard.classList.add('active');
//             });
//         });

//         // Handle sport button clicks (delegated)
//         document.addEventListener('click', (e) => {
//             if (e.target.closest('.sport-btn')) {
//                 const btn = e.target.closest('.sport-btn');

//                 const sportId = btn.dataset.sportId;
//                 const ground = btn.dataset.ground;

//                 // Clear previous batches
//                 const batchesDiv = document.querySelector(`.batches-list[data-ground-batches="${ground}"]`);
//                 batchesDiv.style.display = 'block';
//                 batchesDiv.innerHTML = '';

//                 const filteredBatches = allBatches.filter(batch => String(batch.sport_id) === sportId);

//                 if (filteredBatches.length > 0) {
//                     filteredBatches.forEach(batch => {
//                         const div = document.createElement('div');
//                         div.className = 'batch-card';

//                         const badge = batch.price > 1500 ?
//                             '<span class="recommended-badge">Value For Money</span>' :
//                             '';

//                         const sport = groupedSports[ground].find(s => s.id == sportId);
//                     //     div.innerHTML = `
//                     //     ${badge}
//                     //     <div class="details">
//                     //       <div class="d-flex align-items-center mb-2">
//                     //         <img src="public/uploads/sports/${sport.image}"
//                     //           alt="${sport.sport_name} Image"
//                     //           class="rounded-circle me-3"
//                     //           style="width:40px; height:40px; object-fit:cover;">
//                     //         <div>
//                     //           <h6 class="mb-0">${sport.sport_name}</h6>
//                     //           <p class="mb-0 small">${batch.name}</p>
//                     //         </div>
//                     //       </div>
//                     //       <div class="d-flex justify-content-between align-items-center">
//                     //         <div class="text-start">
//                     //           <p class="fw-bold">Session(s)</p>
//                     //           <p>${batch.duration.replace('Month', '').trim()}</p>
//                     //         </div>
//                     //         <div class="text-end">
//                     //           <p class="text-muted small">Starting from</p>
//                     //           <p class="fw-bold">₹${Number(batch.price).toLocaleString('en-IN')}</p>
//                     //         </div>
//                     //       </div>
//                     //       <div class="d-flex justify-content-between align-items-center">
//                     //         <div class="text-start">
//                     //           <p>${batch.age_group} Years</p>
//                     //         </div>
//                     //         <div class="text-end">
//                     //           <p class="text-muted small">
//                     //             ${new Date(batch.month + '-01').toLocaleString('en-US', { month: 'short' })}
//                     //           </p>
//                     //         </div>
//                     //       </div>
//                     //     </div>
//                     //   `;
                    
//                     div.innerHTML = `
//                             ${badge}
//                             <div class="details">
//                               <div class="d-flex align-items-center mb-2">
//                                 <img src="public/uploads/sports/${sport.image}"
//                                   alt="${sport.sport_name} Image"
//                                   class="rounded-circle me-3"
//                                   style="width:40px; height:40px; object-fit:cover;">
//                                 <div>
//                                   <h6 class="mb-0">${sport.sport_name}</h6>
//                                   <p class="mb-0 small">${batch.name}</p>
//                                 </div>
//                               </div>
//                               <div class="d-flex justify-content-between align-items-center">
//                                 <div class="text-start">
//                                   <p class="fw-bold">Session(s)</p>
//                                   <p>${batch.duration.replace('Month', '').trim()}</p>
//                                 </div>
//                                 <div class="text-end">
//                                   <p class="text-muted small">Starting from</p>
//                                   <p class="fw-bold">₹${Number(batch.price).toLocaleString('en-IN')}</p>
//                                 </div>
//                               </div>
//                               <div class="d-flex justify-content-between align-items-center">
//                                 <div class="text-start">
//                                   <p>${batch.age_group} Years</p>
//                                 </div>
//                                 <div class="text-end">
//                                   <p class="text-muted small">
//                                     ${new Date(batch.month + '-01').toLocaleString('en-US', { month: 'short' })}
//                                   </p>
//                                 </div>
//                               </div>
//                               <!-- ✅ Book Now Button -->
//                               <div class="text-center mt-3">
//                                 <button class="book-now-btn" data-batch-id="${batch.id}" data-coach-id="${batch.coach_id}">Book Now</button>
//                               </div>
//                             </div>
//                         `;


//                         div.dataset.batchId = batch.id;
//                         div.dataset.coachId = batch.coach_id;
//                         batchesDiv.appendChild(div);
//                     });
//                 } else {
//                     batchesDiv.innerHTML =
//                         '<p class="text-muted text-center">No batches found for this sport.</p>';
//                 }

//                 // Highlight selected sport
//                 document.querySelectorAll('.sport-btn').forEach(b => b.classList.remove('active'));
//                 btn.classList.add('active');

//                 // Reset coaches list
//                 resetCoachesList();
//             }

//             // Handle batch card click or Book Now button
//             if (e.target.closest('.batch-card') || e.target.classList.contains('book-now-btn')) {
//                 const batchCard = e.target.closest('.batch-card');
//                 const batchId = batchCard ? batchCard.dataset.batchId : e.target.dataset.batchId;

//                 const coachesList = document.getElementById('coaches-list');
//                 if (!coachesList) {
//                     console.error('Coaches list element not found!');
//                     return;
//                 }

//                 const selectedBatch = allBatches.find(b => String(b.id) === batchId);
//                 if (!selectedBatch) {
//                     coachesList.innerHTML = '<p class="text-muted text-center">Batch not found.</p>';
//                     return;
//                 }

//                 const selectedCoach = allCoaches.find(c => String(c.id) === String(selectedBatch.coach_id));
//                 if (!selectedCoach) {
//                     coachesList.innerHTML =
//                         '<p class="text-muted text-center">No coach found for this batch.</p>';
//                     return;
//                 }

//                 const ground = Object.keys(groupedSports).find(g => groupedSports[g].some(s => String(s
//                     .id) === String(selectedBatch.sport_id)));
//                 const selectedSport = groupedSports[ground]?.find(s => String(s.id) === String(selectedBatch
//                     .sport_id));
//                 if (!selectedSport) {
//                     coachesList.innerHTML = '<p class="text-muted text-center">No sport details found.</p>';
//                     return;
//                 }


//                 // Helper to only render a row if value exists
//                 function infoRow(icon, label, value) {
//     if (!value || value.trim() === '') return '';
//     return `
//         <p class="mb-1 d-flex flex-wrap align-items-center">
//             <span class="me-2 fs-5 text-primary">${icon}</span>
//             <strong class="me-1">${label}:</strong> 
//             <span style="overflow-inline: auto;">${value}</span>
//         </p>
//     `;
// }

//                 if (selectedBatch && selectedCoach && selectedSport) {
//                     coachesList.innerHTML = `
//                         <div class="col-12 mb-4">
//                             <div class="card shadow-lg border-0 overflow-hidden rounded-4">
//                                 <div class="card-body p-4 bg-light">
//                                     <div class="g-4 align-items-start">
                                        
//                                         <!-- Coach Profile -->
//                                         <div class="col-12  mb-4 text-center border-end">
//                                             <img src="<?= base_url('/public/uploads/coaches/') ?>${selectedCoach.image || 'default.jpg'}"
//                                                 alt="${selectedCoach.name} Image"
//                                                 class="coach-image rounded-circle shadow-lg border border-3 border-white"
//                                                 style="width: 120px; height: 120px; object-fit: cover;">
//                                             <h4 class="fw-bold text-primary mt-3">${selectedCoach.name}</h4>
//                                             <div class="mt-3 text-start">
//                                                 ${infoRow('<i class="bi bi-trophy-fill"></i>', 'Coach For', selectedSport.sport_name)}
//                                                 ${infoRow('<i class="bi bi-award-fill"></i>', 'Certification', selectedCoach.certification_text)}
//                                                 ${infoRow('<i class="bi bi-star-fill text-warning"></i>', 'Awards', selectedCoach.awards)}
//                                                 ${infoRow('<i class="bi bi-flag-fill"></i>', 'Achievements', selectedSport.achivements)}
//                                             </div>
//                                         </div>
                
//                                         <!-- Sport & Batch Info -->
//                                         <div class="col-12  mb-4 border-end">
//                                             <h5 class="text-secondary fw-bold mb-3 border-bottom pb-2">Batch Details</h5>
//                                             ${infoRow('<i class="bi bi-dribbble"></i>', 'Sport Name', selectedSport.sport_name)}
//                                             ${infoRow('<i class="bi bi-geo-alt-fill"></i>', 'Ground', ground || selectedBatch.ground)}
//                                             ${infoRow('<i class="bi bi-people-fill"></i>', 'Age Group', selectedBatch.age_group)}
//                                             ${infoRow('<i class="bi bi-clock-history"></i>', 'Duration', selectedBatch.duration)}
//                                             ${infoRow('<i class="bi bi-clock-history"></i>', 'Timing', `${selectedBatch.start_time} - ${selectedBatch.end_time}`)}
//                                             ${infoRow('<i class="bi bi-calendar-event-fill"></i>', 'Days', selectedBatch.days)}
//                                             ${infoRow('<i class="bi bi-cash-stack"></i>', 'Price', `₹${Number(selectedBatch.price).toLocaleString('en-IN')}`)}
//                                             ${infoRow('<i class="bi bi-building"></i>', 'Complex Info', selectedSport.complex_info)}
//                                         </div>
                
//                                         <!-- Coach Bio -->
//                                         <div class="col-12  mb-4">
//                                             <h5 class="text-secondary fw-bold mb-3 border-bottom pb-2">Coach Bio</h5>
//                                             <div class="bio-text small text-muted" style="max-height: 150px; overflow: hidden;text-align: left;">
//                                                 ${selectedCoach.coachbio || 'No bio available.'}
//                                             </div>
//                                             <a href="#" class="read-more text-primary fw-bold small mt-2 d-inline-block">Read More</a>
//                                         </div>
                
//                                     </div>
//                                 </div>
//                             </div>
//                         </div>
//                     `;
//                 }


//                 // Highlight selected batch
//                 document.querySelectorAll('.batch-card').forEach(card => card.classList.remove('active'));
//                 if (batchCard) batchCard.classList.add('active');
//             }
//         });

//         // Utility functions
//         function resetSportsAndBatches() {
//             document.querySelectorAll('.sports-list').forEach(div => {
//                 div.style.display = 'none';
//                 div.innerHTML = '';
//             });
//             document.querySelectorAll('.batches-list').forEach(div => {
//                 div.style.display = 'none';
//                 div.innerHTML = '';
//             });
//         }

//         function resetCoachesList() {
//             const coachesList = document.getElementById('coaches-list');
//             if (coachesList) {
//                 coachesList.innerHTML =
//                     '<p class="text-muted text-center">Please select a batch to see available coaches.</p>';
//             }
//         }
//     });
document.addEventListener('DOMContentLoaded', () => {
    const groundCards = document.querySelectorAll('.ground-card');

    // ✅ Custom SEO alt text mapping
    const sportAltTexts = {
        "Cricket": "Cricket coaching program at Nahata Sports Complex Pune",
        "Basketball": "Basketball coaching program at Nahata Sports Complex Pune",
        "Badminton": "Badminton coaching program at Nahata Sports Complex Pune",
        "Skating": "Skating coaching program at Nahata Sports Complex Pune",
        "Karate": "Karate coaching program at Nahata Sports Complex Pune",
        "Kids fitness": "Kids fitness training at Nahata Sports Complex Pune",
        "Dance/Zumba": "Dance and Zumba fitness classes at Nahata Sports Complex Pune"
    };

    groundCards.forEach(groundCard => {
        groundCard.addEventListener('click', () => {
            const ground = groundCard.getAttribute('data-ground');

            // Reset UI
            resetSportsAndBatches();
            resetCoachesList();

            // Show sports list container for selected ground
            const sportsDiv = document.querySelector(
                `.sports-list[data-ground-sports="${ground}"]`);
            sportsDiv.style.display = 'block';

            // Clear old sports buttons
            sportsDiv.innerHTML = '';

            // Create image-only buttons for sports
            groupedSports[ground].forEach(sport => {
                const btn = document.createElement('button');
                btn.className = 'btn sport-btn mb-2 p-0 border-0';

                const img = document.createElement('img');
                img.src = `public/uploads/sports/${sport.image}`;
                img.alt = sportAltTexts[sport.sport_name] || `${sport.sport_name} program at Nahata Sports Complex Pune`; // ✅ SEO alt
                img.style.width = '80px';
                img.style.height = '80px';
                img.style.objectFit = 'cover';
                img.classList.add('rounded');

                const name = document.createElement('span');
                name.textContent = sport.sport_name;
                name.className = 'mt-2 text-center';

                btn.appendChild(img);
                btn.appendChild(name);

                btn.dataset.sportId = sport.id;
                btn.dataset.ground = ground;
                btn.dataset.image = sport.image;
                btn.setAttribute('aria-label', `Select ${sport.sport_name} sport`);

                sportsDiv.appendChild(btn);
            });

            // Highlight selected ground
            groundCards.forEach(card => card.classList.remove('active'));
            groundCard.classList.add('active');
        });
    });

    // Handle sport button clicks (delegated)
    document.addEventListener('click', (e) => {
        if (e.target.closest('.sport-btn')) {
            const btn = e.target.closest('.sport-btn');

            const sportId = btn.dataset.sportId;
            const ground = btn.dataset.ground;

            // Clear previous batches
            const batchesDiv = document.querySelector(`.batches-list[data-ground-batches="${ground}"]`);
            batchesDiv.style.display = 'block';
            batchesDiv.innerHTML = '';

            const filteredBatches = allBatches.filter(batch => String(batch.sport_id) === sportId);

            if (filteredBatches.length > 0) {
                filteredBatches.forEach(batch => {
                    const div = document.createElement('div');
                    div.className = 'batch-card';

                    const badge = batch.price > 1500 ?
                        '<span class="recommended-badge">Value For Money</span>' :
                        '';

                    const sport = groupedSports[ground].find(s => s.id == sportId);

                    div.innerHTML = `
                        ${badge}
                        <div class="details">
                          <div class="d-flex align-items-center mb-2">
                            <img src="public/uploads/sports/${sport.image}"
                              alt="${sportAltTexts[sport.sport_name] || sport.sport_name + ' program at Nahata Sports Complex Pune'}"
                              class="rounded-circle me-3"
                              style="width:40px; height:40px; object-fit:cover;">
                            <div>
                              <h6 class="mb-0">${sport.sport_name}</h6>
                              <p class="mb-0 small">${batch.name}</p>
                            </div>
                          </div>
                          <div class="d-flex justify-content-between align-items-center">
                            <div class="text-start">
                              <p class="fw-bold">Session(s)</p>
                              <p>${batch.duration.replace('Month', '').trim()}</p>
                            </div>
                            <div class="text-end">
                              <p class="text-muted small">Starting from</p>
                              <p class="fw-bold">₹${Number(batch.price).toLocaleString('en-IN')}</p>
                            </div>
                          </div>
                          <div class="d-flex justify-content-between align-items-center">
                            <div class="text-start">
                              <p>${batch.age_group} Years</p>
                            </div>
                            <div class="text-end">
                              <p class="text-muted small">
                                ${new Date(batch.month + '-01').toLocaleString('en-US', { month: 'short' })}
                              </p>
                            </div>
                          </div>
                          <!-- ✅ Book Now Button -->
                          <div class="text-center mt-3">
                            <button class="book-now-btn" data-batch-id="${batch.id}" data-coach-id="${batch.coach_id}">Book Now</button>
                          </div>
                        </div>
                    `;

                    div.dataset.batchId = batch.id;
                    div.dataset.coachId = batch.coach_id;
                    batchesDiv.appendChild(div);
                });
            } else {
                batchesDiv.innerHTML =
                    '<p class="text-muted text-center">No batches found for this sport.</p>';
            }

            // Highlight selected sport
            document.querySelectorAll('.sport-btn').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');

            // Reset coaches list
            resetCoachesList();
        }

        // Handle batch card click or Book Now button
        if (e.target.closest('.batch-card') || e.target.classList.contains('book-now-btn')) {
            const batchCard = e.target.closest('.batch-card');
            const batchId = batchCard ? batchCard.dataset.batchId : e.target.dataset.batchId;

            const coachesList = document.getElementById('coaches-list');
            if (!coachesList) {
                console.error('Coaches list element not found!');
                return;
            }

            const selectedBatch = allBatches.find(b => String(b.id) === batchId);
            if (!selectedBatch) {
                coachesList.innerHTML = '<p class="text-muted text-center">Batch not found.</p>';
                return;
            }

            const selectedCoach = allCoaches.find(c => String(c.id) === String(selectedBatch.coach_id));
            if (!selectedCoach) {
                coachesList.innerHTML =
                    '<p class="text-muted text-center">No coach found for this batch.</p>';
                return;
            }

            const ground = Object.keys(groupedSports).find(g => groupedSports[g].some(s => String(s
                .id) === String(selectedBatch.sport_id)));
            const selectedSport = groupedSports[ground]?.find(s => String(s.id) === String(selectedBatch
                .sport_id));
            if (!selectedSport) {
                coachesList.innerHTML = '<p class="text-muted text-center">No sport details found.</p>';
                return;
            }

            // Helper to only render a row if value exists
            function infoRow(icon, label, value) {
                if (!value || value.trim() === '') return '';
                return `
                    <p class="mb-1 d-flex flex-wrap align-items-center">
                        <span class="me-2 fs-5 text-primary">${icon}</span>
                        <strong class="me-1">${label}:</strong> 
                        <span style="overflow-inline: auto;">${value}</span>
                    </p>
                `;
            }

            if (selectedBatch && selectedCoach && selectedSport) {
                coachesList.innerHTML = `
                    <div class="col-12 mb-4">
                        <div class="card shadow-lg border-0 overflow-hidden rounded-4">
                            <div class="card-body p-4 bg-light">
                                <div class="g-4 align-items-start">
                                    
                                    <!-- Coach Profile -->
                                    <div class="col-12  mb-4 text-center border-end">
                                        <img src="<?= base_url('/public/uploads/coaches/') ?>${selectedCoach.image || 'default.jpg'}"
                                            alt="Coach ${selectedCoach.name} for ${selectedSport.sport_name} at Nahata Sports Complex Pune"
                                            class="coach-image rounded-circle shadow-lg border border-3 border-white"
                                            style="width: 120px; height: 120px; object-fit: cover;">
                                        <h4 class="fw-bold text-primary mt-3">${selectedCoach.name}</h4>
                                        <div class="mt-3 text-start">
                                            ${infoRow('<i class="bi bi-trophy-fill"></i>', 'Coach For', selectedSport.sport_name)}
                                            ${infoRow('<i class="bi bi-award-fill"></i>', 'Certification', selectedCoach.certification_text)}
                                            ${infoRow('<i class="bi bi-star-fill text-warning"></i>', 'Awards', selectedCoach.awards)}
                                            ${infoRow('<i class="bi bi-flag-fill"></i>', 'Achievements', selectedSport.achivements)}
                                        </div>
                                    </div>
            
                                    <!-- Sport & Batch Info -->
                                    <div class="col-12  mb-4 border-end">
                                        <h5 class="text-secondary fw-bold mb-3 border-bottom pb-2">Batch Details</h5>
                                        ${infoRow('<i class="bi bi-dribbble"></i>', 'Sport Name', selectedSport.sport_name)}
                                        ${infoRow('<i class="bi bi-geo-alt-fill"></i>', 'Ground', ground || selectedBatch.ground)}
                                        ${infoRow('<i class="bi bi-people-fill"></i>', 'Age Group', selectedBatch.age_group)}
                                        ${infoRow('<i class="bi bi-clock-history"></i>', 'Duration', selectedBatch.duration)}
                                        ${infoRow('<i class="bi bi-clock-history"></i>', 'Timing', `${selectedBatch.start_time} - ${selectedBatch.end_time}`)}
                                        ${infoRow('<i class="bi bi-calendar-event-fill"></i>', 'Days', selectedBatch.days)}
                                        ${infoRow('<i class="bi bi-cash-stack"></i>', 'Price', `₹${Number(selectedBatch.price).toLocaleString('en-IN')}`)}
                                        ${infoRow('<i class="bi bi-building"></i>', 'Complex Info', selectedSport.complex_info)}
                                    </div>
            
                                    <!-- Coach Bio -->
                                    <div class="col-12  mb-4">
                                        <h5 class="text-secondary fw-bold mb-3 border-bottom pb-2">Coach Bio</h5>
                                        <div class="bio-text small text-muted" style="max-height: 150px; overflow: hidden;text-align: left;">
                                            ${selectedCoach.coachbio || 'No bio available.'}
                                        </div>
                                        <a href="#" class="read-more text-primary fw-bold small mt-2 d-inline-block">Read More</a>
                                    </div>
            
                                </div>
                            </div>
                        </div>
                    </div>
                `;
            }

            // Highlight selected batch
            document.querySelectorAll('.batch-card').forEach(card => card.classList.remove('active'));
            if (batchCard) batchCard.classList.add('active');
        }
    });

    // Utility functions
    function resetSportsAndBatches() {
        document.querySelectorAll('.sports-list').forEach(div => {
            div.style.display = 'none';
            div.innerHTML = '';
        });
        document.querySelectorAll('.batches-list').forEach(div => {
            div.style.display = 'none';
            div.innerHTML = '';
        });
    }

    function resetCoachesList() {
        const coachesList = document.getElementById('coaches-list');
        if (coachesList) {
            coachesList.innerHTML =
                '<p class="text-muted text-center">Please select a batch to see available coaches.</p>';
        }
    }
});

    
    document.addEventListener('click', async (e) => {
        if (e.target.classList.contains('book-now-btn')) {
            const batchId = e.target.dataset.batchId;
            const coachId = e.target.dataset.coachId;
    
            if (!coachId) {
                alert("Coach not found for this batch.");
                return;
            }
    
            try {
                const response = await fetch("<?= base_url('api/instant-enquiry') ?>", {
                    method: "POST",
                    headers: { "Content-Type": "application/json" },
                    body: JSON.stringify({ batch_id: batchId, coach_id: coachId })
                });
    
                const result = await response.json();
    
                if (result.success) {
                    alert("✅ " + result.message);
                    setTimeout(() => {
                        window.location.href = "<?= base_url('/') ?>";
                    }, 2000); // 2 seconds delay
                } else {
                    if (result.message.includes("login")) {
                        const loginModal = new bootstrap.Modal(document.getElementById('loginModal'));
                        loginModal.show();
                    } else {
                        alert("❌ " + result.message);
                    }
                }
            } catch (error) {
                console.error("Booking failed:", error);
                alert("Something went wrong. Please try again.");
            }
        }
    });

    
    document.addEventListener('click', function(e) {
    if (e.target.classList.contains('read-more')) {
        e.preventDefault();
        const bio = e.target.previousElementSibling;
        bio.classList.toggle('expanded');
        e.target.textContent = bio.classList.contains('expanded') ? 'Read Less' : 'Read More';
    }
});

</script>



<?= $this->endSection() ?>