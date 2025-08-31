 <!-- Modal -->
 <div class="modal fade" id="leads-modal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
     aria-labelledby="staticBackdropLabel" aria-hidden="true">
     <div class="modal-dialog ">

         <div class="leads-loader card py-5">
             <div class="d-flex justify-content-center">
                 <div class="spinner-border text-danger" role="status">
                     <span class="visually-hidden">Loading...</span>
                 </div>

             </div>
         </div>
         <div class="form-wizard d-none ">
             {{-- landing modal  --}}
             <div class="modal-content" id="landing-modal" data-title="Need developing: ">
                 <div class="progress" style="width: 25%">
                     <div class="progress-bar"></div>
                 </div>

                 <form action="" id="form1" class="px-2">
                     <div class="modal-header border-0">
                         <h5 class="modal-title text-center mt-2" id="staticBackdropLabel">What do you need developing?
                         </h5>
                         <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                     </div>
                     <div class="alert alert-danger d-none mx-3 text-danger validationError">
                         Please provide an answer.
                     </div>
                     <div class="modal-body">


                         <ul class="list-group first-ul">
                             <li class="list-group-item">
                                 <div class="form-check d-flex align-items-center">
                                     <input class="form-check-input me-3" type="radio" name="flexRadioDefault"
                                         id="new-website">
                                     <label class="form-check-label fs-6 text-sacondary mt-1" for="new-website">
                                         A new website
                                     </label>
                                 </div>
                             </li>
                             <li class="list-group-item">
                                 <div class="form-check d-flex align-items-center">
                                     <input class="form-check-input me-3" type="radio" name="flexRadioDefault"
                                         id="revamp-website">
                                     <label class="form-check-label fs-6 text-sacondary mt-1" for="revamp-website">
                                         Revamp your website
                                     </label>
                                 </div>
                             </li>
                             <li class="list-group-item">
                                 <div class="form-check d-flex align-items-center">
                                     <input class="form-check-input me-3" type="radio" name="flexRadioDefault"
                                         id="android-app">
                                     <label class="form-check-label fs-6 text-sacondary mt-1" for="android-app">
                                         Android Application
                                     </label>
                                 </div>
                             </li>
                             <li class="list-group-item">
                                 <div class="form-check d-flex align-items-center">
                                     <input class="form-check-input me-3 choose-other" type="radio"
                                         name="flexRadioDefault" id="others">

                                     <input class="form-control form-control-sm other-input shadow-sm" type="text"
                                         placeholder="Others" id="other-select">

                                 </div>
                             </li>

                         </ul>



                     </div>
                     <div class="modal-footer d-flex justify-content-between border-0">
                         <button type="button" class="btn btn-light border text-dark back-btn invisible">Back</button>
                         <button type="button" class="btn btn-danger continue-btn firt-step">Continue</button>
                     </div>
                 </form>
             </div>
             {{-- new-website  --}}
             <div class="modal-content" id="form-new-website" data-title="Need Website: ">
                 <div class="progress" style="width: 40%">
                     <div class="progress-bar"></div>
                 </div>
                 <form action="" id="form2" class="px-2">
                     <div class="modal-header border-0">
                         <h5 class="modal-title text-center mt-2" id="staticBackdropLabel">What Kind of website you
                             wants
                             to develop?
                         </h5>
                         <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                     </div>
                     <div class="alert alert-danger d-none mx-3 text-danger validationError">
                         Please provide an answer.
                     </div>
                     <div class="modal-body">


                         <ul class="list-group first-ul">
                             <li class="list-group-item">
                                 <div class="form-check d-flex align-items-center">
                                     <input class="form-check-input me-3" type="radio" name="flexRadioDefault"
                                         id="ecommerce">
                                     <label class="form-check-label fs-6 text-sacondary mt-1" for="ecommerce">
                                         Ecommerce
                                     </label>
                                 </div>
                             </li>
                             <li class="list-group-item">
                                 <div class="form-check d-flex align-items-center">
                                     <input class="form-check-input me-3" type="radio" name="flexRadioDefault"
                                         id="restaurant">
                                     <label class="form-check-label fs-6 text-sacondary mt-1" for="restaurant">
                                         Restaurant
                                     </label>
                                 </div>
                             </li>
                             <li class="list-group-item">
                                 <div class="form-check d-flex align-items-center">
                                     <input class="form-check-input me-3" type="radio" name="flexRadioDefault"
                                         id="cab-booking">
                                     <label class="form-check-label fs-6 text-sacondary mt-1" for="cab-booking">
                                         Cab Booking
                                     </label>
                                 </div>
                             </li>
                             <li class="list-group-item">
                                 <div class="form-check d-flex align-items-center">
                                     <input class="form-check-input me-3" type="radio" name="flexRadioDefault"
                                         id="basic-portfolio">
                                     <label class="form-check-label fs-6 text-sacondary mt-1" for="basic-portfolio">
                                         Basic/portfolio
                                     </label>
                                 </div>
                             </li>

                         </ul>

                     </div>
                     <div class="modal-footer d-flex justify-content-between border-0">
                         <button type="button"
                             class="btn btn-light border text-dark back-btn new-website-back">Back</button>
                         <button type="button" class="btn btn-danger continue-btn second-step">Continue</button>
                     </div>
                 </form>
             </div>


             {{-- ecommerce-site  --}}
             <div class="modal-content" id="form-ecommerce-site" data-title="Need Ecommerce: ">
                 <div class="progress" style="width: 60%">
                     <div class="progress-bar"></div>
                 </div>
                 <form action="" id="form3" class="px-2">
                     <div class="modal-header border-0">
                         <h5 class="modal-title text-center mt-2" id="staticBackdropLabel">What Kind of E-commerce do
                             you
                             require?
                         </h5>
                         <button type="button" class="btn-close" data-bs-dismiss="modal"
                             aria-label="Close"></button>
                     </div>
                     <div class="alert alert-danger d-none mx-3 text-danger validationError">
                         Please provide an answer.
                     </div>
                     <div class="modal-body">


                         <ul class="list-group first-ul">
                             <li class="list-group-item">
                                 <div class="form-check d-flex align-items-center">
                                     <input class="form-check-input me-3" type="radio" name="flexRadioDefault"
                                         id="pre-made-software-ecommerce-website">
                                     <label class="form-check-label fs-6 text-sacondary mt-1"
                                         for="pre-made-software-ecommerce-website">
                                         Pre Made Software
                                     </label>
                                 </div>
                             </li>
                             <li class="list-group-item">
                                 <div class="form-check d-flex align-items-center">
                                     <input class="form-check-input me-3" type="radio" name="flexRadioDefault"
                                         id="crate-own-from-scratch-ecommerce-website">
                                     <label class="form-check-label fs-6 text-sacondary mt-1"
                                         for="crate-own-from-scratch-ecommerce-website">
                                         Create own from scratch
                                     </label>
                                 </div>
                             </li>

                         </ul>
                     </div>
                     <div class="modal-footer d-flex justify-content-between border-0">
                         <button type="button"
                             class="btn btn-light border text-dark back-btn ecommerce-site-back">Back</button>
                         <button type="button" class="btn btn-danger continue-btn third-step">Continue</button>
                     </div>
                 </form>
             </div>

             {{-- restaurant  --}}
             <div class="modal-content" id="form-restaurant-site" data-title="Need Retaurant: ">
                 <div class="progress" style="width: 60%">
                     <div class="progress-bar"></div>
                 </div>
                 <form action="" id="form4" class="px-2">
                     <div class="modal-header border-0">
                         <h5 class="modal-title text-center mt-2" id="staticBackdropLabel">What Kind of Resturant do
                             you
                             require?
                         </h5>
                         <button type="button" class="btn-close" data-bs-dismiss="modal"
                             aria-label="Close"></button>
                     </div>
                     <div class="alert alert-danger d-none mx-3 text-danger validationError">
                         Please provide an answer.
                     </div>
                     <div class="modal-body">


                         <ul class="list-group first-ul">
                             <li class="list-group-item">
                                 <div class="form-check d-flex align-items-center">
                                     <input class="form-check-input me-3" type="radio" name="flexRadioDefault"
                                         id="pre-made-software-restaurant-website">
                                     <label class="form-check-label fs-6 text-sacondary mt-1"
                                         for="pre-made-software-restaurant-website">
                                         Pre Made Software
                                     </label>
                                 </div>
                             </li>
                             <li class="list-group-item">
                                 <div class="form-check d-flex align-items-center">
                                     <input class="form-check-input me-3" type="radio" name="flexRadioDefault"
                                         id="crate-own-from-scratch-restaurant-website">
                                     <label class="form-check-label fs-6 text-sacondary mt-1"
                                         for="crate-own-from-scratch-restaurant-website">
                                         Create own from scratch
                                     </label>
                                 </div>
                             </li>

                         </ul>
                     </div>
                     <div class="modal-footer d-flex justify-content-between border-0">
                         <button type="button"
                             class="btn btn-light border text-dark back-btn restaurant-site-back">Back</button>
                         <button type="button" class="btn btn-danger continue-btn third-step">Continue</button>
                     </div>
                 </form>
             </div>

             {{-- cab-booking  --}}
             <div class="modal-content" id="form-cab-booking-site" data-title="Need Cab Booking: ">
                 <div class="progress" style="width:60%">
                     <div class="progress-bar"></div>
                 </div>
                 <form action="" id="form5" class="px-2">
                     <div class="modal-header border-0">
                         <h5 class="modal-title text-center mt-2" id="staticBackdropLabel">What Kind of Cab booking do
                             you
                             require?
                         </h5>
                         <button type="button" class="btn-close" data-bs-dismiss="modal"
                             aria-label="Close"></button>
                     </div>
                     <div class="alert alert-danger d-none mx-3 text-danger validationError">
                         Please provide an answer.
                     </div>
                     <div class="modal-body">


                         <ul class="list-group first-ul">
                             <li class="list-group-item">
                                 <div class="form-check d-flex align-items-center">
                                     <input class="form-check-input me-3" type="radio" name="flexRadioDefault"
                                         id="pre-made-software-cab-booking-website">
                                     <label class="form-check-label fs-6 text-sacondary mt-1"
                                         for="pre-made-software-cab-booking-website">
                                         Pre Made Software
                                     </label>
                                 </div>
                             </li>
                             <li class="list-group-item">
                                 <div class="form-check d-flex align-items-center">
                                     <input class="form-check-input me-3" type="radio" name="flexRadioDefault"
                                         id="crate-own-from-scratch-cab-booking-website">
                                     <label class="form-check-label fs-6 text-sacondary mt-1"
                                         for="crate-own-from-scratch-cab-booking-website">
                                         Create own from scratch
                                     </label>
                                 </div>
                             </li>

                         </ul>
                     </div>
                     <div class="modal-footer d-flex justify-content-between border-0">
                         <button type="button"
                             class="btn btn-light border text-dark back-btn cab-booking-site-back">Back</button>
                         <button type="button" class="btn btn-danger continue-btn third-step">Continue</button>
                     </div>
                 </form>
             </div>

             {{-- basic-portfolio  --}}
             <div class="modal-content" id="form-basic-portfolio-site" data-title="Need Basic: ">
                 <div class="progress" style="width:60%">
                     <div class="progress-bar"></div>
                 </div>
                 <form action="" id="form6" class="px-2">
                     <div class="modal-header border-0">
                         <h5 class="modal-title text-center mt-2" id="staticBackdropLabel">What technology you wants
                             to
                             use?
                         </h5>
                         <button type="button" class="btn-close" data-bs-dismiss="modal"
                             aria-label="Close"></button>
                     </div>
                     <div class="alert alert-danger d-none mx-3 text-danger validationError">
                         Please provide an answer.
                     </div>
                     <div class="modal-body">


                         <ul class="list-group first-ul">
                             <li class="list-group-item">
                                 <div class="form-check d-flex align-items-center">
                                     <input class="form-check-input me-3" type="radio" name="flexRadioDefault"
                                         id="wordpress-website">
                                     <label class="form-check-label fs-6 text-sacondary mt-1" for="wordpress-website">
                                         WordPress
                                     </label>
                                 </div>
                             </li>
                             <li class="list-group-item">
                                 <div class="form-check d-flex align-items-center">
                                     <input class="form-check-input me-3" type="radio" name="flexRadioDefault"
                                         id="html-css-website">
                                     <label class="form-check-label fs-6 text-sacondary mt-1" for="html-css-website">
                                         HTML/CSS Website
                                     </label>
                                 </div>
                             </li>

                         </ul>
                     </div>
                     <div class="modal-footer d-flex justify-content-between border-0">
                         <button type="button"
                             class="btn btn-light border text-dark back-btn basic-portfolio-site-back">Back</button>
                         <button type="button" class="btn btn-danger continue-btn third-step">Continue</button>
                     </div>
                 </form>
             </div>

             {{-- revamp-site --}}
             <div class="modal-content" id="form-revamp-site">
                 <div class="progress" style="width:50%">
                     <div class="progress-bar"></div>
                 </div>
                 <form action="" id="form7" class="px-2">
                     <div class="modal-header border-0">
                         <h5 class="modal-title text-center mt-2" id="staticBackdropLabel">Please add details about
                             your
                             current website
                         </h5>
                         <button type="button" class="btn-close" data-bs-dismiss="modal"
                             aria-label="Close"></button>
                     </div>
                     <div class="alert alert-danger d-none mx-3 text-danger validationError">
                         Please provide an answer.
                     </div>
                     <div class="modal-body">

                         <ul class="list-group first-ul">
                             <li class="list-group-item">

                                 <div class="mb-2">
                                     <input class="form-check-input me-3 revamp-detl" type="radio"
                                         name="flexRadioDefault" id="revamp-detl">
                                     <label for="revamp-detl">Provide Details </label>
                                 </div>
                                 <div class="form-floating">
                                     <textarea class="form-control" name="revamp_details" placeholder="Leave a comment here" id="revamp-textarea"
                                         style="height: 100px"></textarea>

                                 </div>
                             </li>

                         </ul>
                     </div>
                     <div class="modal-footer d-flex justify-content-between border-0">
                         <button type="button"
                             class="btn btn-light border text-dark back-btn revamp-site-back">Back</button>
                         <button type="button" class="btn btn-danger continue-btn second-step">Continue</button>
                     </div>
                 </form>
             </div>

             {{-- android-app  --}}
             <div class="modal-content" id="form-android-app" data-title="Need Android: ">
                 <div class="progress" style="width:50%">
                     <div class="progress-bar"></div>
                 </div>
                 <form action="" id="form8" class="px-2">
                     <div class="modal-header border-0">
                         <h5 class="modal-title text-center mt-2" id="staticBackdropLabel">What kind of android
                             application
                             you wants to develop?
                         </h5>
                         <button type="button" class="btn-close" data-bs-dismiss="modal"
                             aria-label="Close"></button>
                     </div>
                     <div class="alert alert-danger d-none mx-3 text-danger validationError">
                         Please provide an answer.
                     </div>
                     <div class="modal-body">


                         <ul class="list-group first-ul">
                             <li class="list-group-item">
                                 <div class="form-check d-flex align-items-center">
                                     <input class="form-check-input me-3" type="radio" name="flexRadioDefault"
                                         id="ecommerce-android">
                                     <label class="form-check-label fs-6 text-sacondary mt-1" for="ecommerce-android">
                                         E-commerce
                                     </label>
                                 </div>
                             </li>
                             <li class="list-group-item">
                                 <div class="form-check d-flex align-items-center">
                                     <input class="form-check-input me-3" type="radio" name="flexRadioDefault"
                                         id="restaurant-android">
                                     <label class="form-check-label fs-6 text-sacondary mt-1"
                                         for="restaurant-android">
                                         Restaurant
                                     </label>
                                 </div>
                             </li>
                             <li class="list-group-item">
                                 <div class="form-check d-flex align-items-center">
                                     <input class="form-check-input me-3" type="radio" name="flexRadioDefault"
                                         id="dating-android">
                                     <label class="form-check-label fs-6 text-sacondary mt-1" for="dating-android">
                                         Dating
                                     </label>
                                 </div>
                             </li>
                             <li class="list-group-item">
                                 <div class="form-check d-flex align-items-center">
                                     <input class="form-check-input me-3" type="radio" name="flexRadioDefault"
                                         id="cab-booking-android">
                                     <label class="form-check-label fs-6 text-sacondary mt-1"
                                         for="cab-booking-android">
                                         Cab Booking
                                     </label>
                                 </div>
                             </li>
                             <li class="list-group-item">
                                 <div class="form-check d-flex align-items-center">
                                     <input class="form-check-input me-3" type="radio" name="flexRadioDefault"
                                         id="utilities-android">
                                     <label class="form-check-label fs-6 text-sacondary mt-1" for="utilities-android">
                                         Utilities
                                     </label>
                                 </div>
                             </li>
                             <li class="list-group-item">
                                 <div class="form-check d-flex align-items-center">
                                     <input class="form-check-input me-3" type="radio" name="flexRadioDefault"
                                         id="others-android">
                                     <label class="form-check-label fs-6 text-sacondary mt-1" for="others-android">
                                         Others
                                     </label>
                                 </div>
                             </li>

                         </ul>

                     </div>
                     <div class="modal-footer d-flex justify-content-between border-0">
                         <button type="button"
                             class="btn btn-light border text-dark back-btn android-app-back">Back</button>
                         <button type="button" class="btn btn-danger continue-btn second-step">Continue</button>
                     </div>
                 </form>
             </div>
             {{-- technical-knowledge  --}}
             <div class="modal-content" id="form-technical-knowledge" data-title="Technical knowledge: ">
                 <div class="progress" style="width:75%">
                     <div class="progress-bar"></div>
                 </div>
                 <form action="" id="form9" class="px-2">
                     <div class="modal-header border-0">
                         <h5 class="modal-title text-center mt-2" id="staticBackdropLabel">Do you have any idea about
                             basic
                             technical knowledge?
                         </h5>
                         <button type="button" class="btn-close" data-bs-dismiss="modal"
                             aria-label="Close"></button>
                     </div>
                     <div class="alert alert-danger d-none mx-3 text-danger validationError">
                         Please provide an answer.
                     </div>
                     <div class="modal-body">


                         <ul class="list-group first-ul">
                             <li class="list-group-item">
                                 <div class="form-check d-flex align-items-center">
                                     <input class="form-check-input me-3" type="radio" name="flexRadioDefault"
                                         id="technical-knowledge-yes">
                                     <label class="form-check-label fs-6 text-sacondary mt-1"
                                         for="technical-knowledge-yes">
                                         Yes, (I know about hosting,domain)
                                     </label>
                                 </div>
                             </li>
                             <li class="list-group-item">
                                 <div class="form-check d-flex align-items-center">
                                     <input class="form-check-input me-3" type="radio" name="flexRadioDefault"
                                         id="technical-knowledge-no">
                                     <label class="form-check-label fs-6 text-sacondary mt-1"
                                         for="technical-knowledge-no">
                                         No
                                     </label>
                                 </div>
                             </li>

                         </ul>

                     </div>
                     <div class="modal-footer d-flex justify-content-between border-0">
                         <button type="button"
                             class="btn btn-light border text-dark back-btn technical-knowledge-back">Back</button>
                         <button type="button" class="btn btn-danger continue-btn forth-step">Continue</button>
                     </div>
                 </form>
             </div>
             {{-- budget-modal  --}}
             <div class="modal-content" id="form-budget" data-title="Budget: ">
                 <div class="progress" style="width:92%">
                     <div class="progress-bar"></div>
                 </div>
                 <form action="" id="form10" class="px-2">
                     <div class="modal-header border-0">
                         <h5 class="modal-title text-center mt-2" id="staticBackdropLabel">What is your monthly
                             budget?
                         </h5>
                         <button type="button" class="btn-close" data-bs-dismiss="modal"
                             aria-label="Close"></button>
                     </div>
                     <div class="alert alert-danger d-none mx-3 text-danger validationError">
                         Please provide an answer.
                     </div>
                     <div class="modal-body">

                         <ul class="list-group first-ul">
                             <li class="list-group-item py-3">
                                 <div class="form-check d-flex align-items-center">
                                     <input class="form-check-input me-3" type="radio" name="flexRadioDefault"
                                         id="less-than-50k-budget">
                                     <label class="form-check-label fs-6 text-sacondary mt-1"
                                         for="less-than-50k-budget">
                                         Less than &#8377;50K
                                     </label>
                                 </div>
                             </li>
                             <li class="list-group-item py-3">
                                 <div class="form-check d-flex align-items-center">
                                     <input class="form-check-input me-3" type="radio" name="flexRadioDefault"
                                         id="50-99k-budget">
                                     <label class="form-check-label fs-6 text-sacondary mt-1" for="50-99k-budget">
                                         &#8377;50K - &#8377;99K
                                     </label>
                                 </div>
                             </li>
                             <li class="list-group-item py-3">
                                 <div class="form-check d-flex align-items-center">
                                     <input class="form-check-input me-3" type="radio" name="flexRadioDefault"
                                         id="1-2.49lakhs-budget">
                                     <label class="form-check-label fs-6 text-sacondary mt-1"
                                         for="1-2.49lakhs-budget">
                                         &#8377;1 - &#8377;2.49 Lakhs
                                     </label>
                                 </div>
                             </li>
                             <li class="list-group-item py-3">
                                 <div class="form-check d-flex align-items-center">
                                     <input class="form-check-input me-3" type="radio" name="flexRadioDefault"
                                         id="2.5-4.999lakhs-budget">
                                     <label class="form-check-label fs-6 text-sacondary mt-1"
                                         for="2.5-4.999lakhs-budget">
                                         &#8377;2.5 - &#8377;4.9 Lakhs
                                     </label>
                                 </div>
                             </li>
                             <li class="list-group-item py-3">
                                 <div class="form-check d-flex align-items-center">
                                     <input class="form-check-input me-3" type="radio" name="flexRadioDefault"
                                         id="5-99lakhs-budget">
                                     <label class="form-check-label fs-6 text-sacondary mt-1" for="5-99lakhs-budget">
                                         &#8377;5 - &#8377;9.9 Lakhs
                                     </label>
                                 </div>
                             </li>
                             <li class="list-group-item py-3">
                                 <div class="form-check d-flex align-items-center">
                                     <input class="form-check-input me-3" type="radio" name="flexRadioDefault"
                                         id="10-24.9lakhs-budget">
                                     <label class="form-check-label fs-6 text-sacondary mt-1"
                                         for="10-24.9lakhs-budget">
                                         &#8377;10 - &#8377;24.9 Lakhs
                                     </label>
                                 </div>
                             </li>
                             <li class="list-group-item py-3">
                                 <div class="form-check d-flex align-items-center">
                                     <input class="form-check-input me-3" type="radio" name="flexRadioDefault"
                                         id="more-than25lakhs-budget">
                                     <label class="form-check-label fs-6 text-sacondary mt-1"
                                         for="more-than25lakhs-budget">
                                         More than &#8377;25 Lakhs
                                     </label>
                                 </div>
                             </li>
                             <li class="list-group-item py-3">
                                 <div class="form-check d-flex align-items-center">
                                     <input class="form-check-input me-3" type="radio" name="flexRadioDefault"
                                         id="iamnotsure-budget">
                                     <label class="form-check-label fs-6 text-sacondary mt-1" for="iamnotsure-budget">
                                         I'm not sure
                                     </label>
                                 </div>
                             </li>

                         </ul>

                     </div>
                     <div class="modal-footer d-flex justify-content-between border-0">
                         <button type="button"
                             class="btn btn-light border text-dark back-btn budget-back">Back</button>
                         <button type="button" class="btn btn-danger continue-btn fifth-step">Continue</button>
                     </div>
                 </form>
             </div>

             {{-- submission form  --}}
             <div class="modal-content" id="form-submission">
                 <div class="progress" style="width:100%; border-radius: 0!important;">
                     <div class="progress-bar"></div>
                 </div>
                 <form action="" id="form11" class="px-2">
                     <div class="modal-header border-0">
                         <h5 class="modal-title text-center mt-2" id="staticBackdropLabel">Please submit your contact
                             details
                         </h5>
                         <button type="button" class="btn-close" data-bs-dismiss="modal"
                             aria-label="Close"></button>
                     </div>
                     <div class="alert alert-danger d-none mx-3 text-danger validationError">
                         Please provide name and phone no.
                     </div>
                     <div class="modal-body">


                         <ul class="list-group first-ul">
                             <li class="list-group-item py-3">
                                 <div class="input-group mb-3">
                                     <span class="input-group-text"><i class="fa fa-user"></i></span>
                                     <input type="text" class="form-control" id="lead-name" name="name"
                                         placeholder="Enter your name" aria-label="Username"
                                         aria-describedby="basic-addon1">
                                 </div>
                             </li>
                             <li class="list-group-item py-3">
                                 <div class="input-group mb-3">
                                     <span class="input-group-text"><i class="fa fa-phone"></i></span>
                                     <input type="number" class="form-control" id="lead-phone" name="phone"
                                         placeholder="Enter Phone No" aria-label="Username"
                                         aria-describedby="basic-addon1">
                                 </div>
                             </li>
                             <li class="list-group-item py-3">
                                 <div class="input-group mb-3">
                                     <span class="input-group-text"><i class="fa fa-envelope"></i></span>
                                     <input type="email" class="form-control" name="email" id="lead-email"
                                         placeholder="Enter Email(optional)" aria-label="Username"
                                         aria-describedby="basic-addon1">
                                 </div>
                             </li>

                         </ul>

                     </div>
                     <div class="modal-footer d-flex justify-content-between border-0">
                         <button type="button"
                             class="btn btn-light border text-dark back-btn submission-back">Back</button>
                         <button type="button" class="btn btn-danger continue-btn sixth-step"
                             id="lead-submit-btn">Continue</button>
                     </div>
                 </form>
             </div>
         </div>

     </div>
 </div>
 @push('scripts')
     <script>
         $(document).ready(function() {

             if (!localStorage.getItem('leadModalShown')) {
                 $('#leads-modal').modal('show');
                 localStorage.setItem('leadModalShown', 'true');
             }

             $('#leads-modal .modal-dialog')
                 .addClass('small-modal')
                 .css('maxWidth', '300px');

             setTimeout(() => {
                 $('.leads-loader .d-flex').after(
                     '<h4 class="text-danger text-center mt-4">Please wait....</h4>');
             }, 1000);
             setTimeout(() => {
                 $('#leads-modal .modal-dialog')
                     .addClass('small-modal')
                     .css('maxWidth', '600px');
                 $('.form-wizard').removeClass('d-none')
                 $('.leads-loader').addClass('d-none')
             }, 2000);

             $("#form-new-website").hide();
             $("#form-ecommerce-site").hide();
             $("#form-restaurant-site").hide();
             $("#form-cab-booking-site").hide();
             $("#form-basic-portfolio-site").hide();
             $("#form-revamp-site").hide();
             $("#form-android-app").hide();
             $("#form-technical-knowledge").hide();
             $("#form-budget").hide();
             $("#form-submission").hide();


             $(document).on('focus', '.other-input', function() {
                 $(this).prev().prop('checked', true);
             });
             $(document).on('focus', '#revamp-textarea', function() {
                 $("#revamp-detl").prop('checked', true);
             });

             $(document).on('click', '.continue-btn', function() {

                 const currentModal = $(this).closest('.modal-content');
                 const checkedRadioExist = currentModal.find('.form-check-input');
                 const checkedRadio = currentModal.find('.form-check-input:checked');

                 if (checkedRadioExist.length > 0 && checkedRadio.length < 1) {
                     currentModal.find('.validationError').removeClass('d-none');
                     return
                 }
                 if (checkedRadio.hasClass('choose-other')) {
                     if (checkedRadio.next().val() == "") {
                         currentModal.find('.validationError').removeClass('d-none').text(
                             "Please enter other value");
                         return
                     }
                 }
                 if (checkedRadio.hasClass('revamp-detl')) {
                     if ($("#revamp-textarea").val() == "") {
                         currentModal.find('.validationError').removeClass('d-none').text(
                             "Please provide details");
                         return
                     }
                 } else {
                     currentModal.find('.validationError').addClass('d-none');

                 }

                 if (checkedRadioExist.length < 1) {

                     const name = $("#lead-name");
                     const phone = $("#lead-phone");

                     if (name.val() == '' || phone.val() == '') {
                         currentModal.find('.validationError').removeClass('d-none');
                         return
                     } else {
                         currentModal.find('.validationError').addClass('d-none');
                         $(this).text('Please Wait...');
                     }
                 }
                 const checkedRadioId = (checkedRadioExist.length) > 0 ? checkedRadio.attr('id') :
                     'form-submit';


                 const step = $(this).attr('class').split(' ').pop();
                 const previousBack = $(this).prev('.back-btn').attr('class').split(' ').pop();



                 processNext(checkedRadioId, step, previousBack);


             });

             $(document).on('click', '.back-btn', function() {

                 const showDiv = $(this).data('showDiv');
                 const hideDiv = $(this).data('hideDiv');

                 $(showDiv).show();
                 $(hideDiv).hide();

                 const form = $(this).closest("form");
                 form.find('input[type="radio"]:checked').prop('checked', false);

             });


         });


         function processNext(checkedRadioId, step, previousBack) {

             const splitData = checkedRadioId.split('-').pop();

             switch (checkedRadioId) {
                 case 'new-website':
                     $("#form-new-website").show();
                     $('#landing-modal').hide();
                     $('.new-website-back').data('hideDiv', "#form-new-website");
                     $('.new-website-back').data('showDiv', "#landing-modal");
                     break;

                 case 'ecommerce':
                     $("#form-ecommerce-site").show();
                     $('#form-new-website').hide();
                     $('.ecommerce-site-back').data('hideDiv', "#form-ecommerce-site");
                     $('.ecommerce-site-back').data('showDiv', "#form-new-website");
                     break;

                 case 'restaurant':
                     $("#form-restaurant-site").show();
                     $('#form-new-website').hide();
                     $('.restaurant-site-back').data('hideDiv', "#form-restaurant-site");
                     $('.restaurant-site-back').data('showDiv', "#form-new-website");
                     break;


                 case 'cab-booking':
                     $("#form-cab-booking-site").show();
                     $('#form-new-website').hide();
                     $('.cab-booking-site-back').data('hideDiv', "#form-cab-booking-site");
                     $('.cab-booking-site-back').data('showDiv', "#form-new-website");
                     break;


                 case 'basic-portfolio':
                     $("#form-basic-portfolio-site").show();
                     $('#form-new-website').hide();
                     $('.basic-portfolio-site-back').data('hideDiv', "#form-basic-portfolio-site");
                     $('.basic-portfolio-site-back').data('showDiv', "#form-new-website");
                     break;

                 case 'revamp-website':
                     $("#form-revamp-site").show();
                     $('#landing-modal').hide();
                     $('.revamp-site-back').data('hideDiv', "#form-revamp-site");
                     $('.revamp-site-back').data('showDiv', "#landing-modal");
                     break;

                 case 'android-app':
                     $("#form-android-app").show();
                     $('#landing-modal').hide();
                     $('.android-app-back').data('hideDiv', "#form-android-app");
                     $('.android-app-back').data('showDiv', "#landing-modal");
                     break;

                 case 'others':
                     $("#form-technical-knowledge").show();
                     $('#landing-modal').hide();
                     $('.technical-knowledge-back').data('hideDiv', "#form-technical-knowledge");
                     $('.technical-knowledge-back').data('showDiv', "#landing-modal");
                     break;
                 case 'technical-knowledge-yes':
                 case 'technical-knowledge-no':
                     $("#form-budget").show();
                     $('#form-technical-knowledge').hide();
                     $('.budget-back').data('hideDiv', "#form-budget");
                     $('.budget-back').data('showDiv', "#form-technical-knowledge");
                     break;
                 case 'form-submit':
                     prepareSubmission();
                     break;

             }


             if (step == 'second-step' && splitData == 'android') {

                 $("#form-technical-knowledge").show();
                 $("#form-android-app").hide();
                 $('.technical-knowledge-back').data('hideDiv', "#form-technical-knowledge");
                 $('.technical-knowledge-back').data('showDiv', "#form-android-app");

             } else if (step == 'second-step' && checkedRadioId == 'revamp-detl') {
                 $("#form-technical-knowledge").show();
                 $("#form-revamp-site").hide();
                 $('.technical-knowledge-back').data('hideDiv', "#form-technical-knowledge");
                 $('.technical-knowledge-back').data('showDiv', "#form-revamp-site");

             } else if (step == 'third-step' && splitData == 'website') {
                 $("#form-technical-knowledge").show();
                 backProcess(previousBack);
             } else if (step == 'fifth-step' && splitData == 'budget') {
                 $("#form-submission").show();
                 $('#form-budget').hide();
                 $('.submission-back').data('hideDiv', "#form-submission");
                 $('.submission-back').data('showDiv', "#form-budget");
             }



         }

         function backProcess(prevBack) {
             switch (prevBack) {
                 case 'ecommerce-site-back':

                     $("#form-ecommerce-site").hide();
                     $('.technical-knowledge-back').data('hideDiv', "#form-technical-knowledge");
                     $('.technical-knowledge-back').data('showDiv', "#form-ecommerce-site");

                     break;
                 case 'restaurant-site-back':
                     $("#form-restaurant-site").hide();
                     $('.technical-knowledge-back').data('hideDiv', "#form-technical-knowledge");
                     $('.technical-knowledge-back').data('showDiv', "#form-restaurant-site");
                     break;
                 case 'cab-booking-site-back':
                     $("#form-cab-booking-site").hide();
                     $('.technical-knowledge-back').data('hideDiv', "#form-technical-knowledge");
                     $('.technical-knowledge-back').data('showDiv', "#form-cab-booking-site");
                     break;
                 case 'basic-portfolio-site-back':
                     $("#form-basic-portfolio-site").hide();
                     $('.technical-knowledge-back').data('hideDiv', "#form-technical-knowledge");
                     $('.technical-knowledge-back').data('showDiv', "#form-basic-portfolio-site");
                     break;
             }
         }

         function prepareSubmission() {

             let requirementData = {};


             const name = $('#lead-name').val();
             const phone = $('#lead-phone').val();
             const email = $('#lead-email').val();

             $('.modal-content').each(function() {
                 const currentModal = $(this);
                 const checkedRadio = currentModal.find('.form-check-input:checked');
                 let labelText;
                 let heading;
                 if (checkedRadio.length > 0) {
                     labelText = checkedRadio.length > 0 ? currentModal.find(
                         `label[for="${checkedRadio.attr('id')}"]`).text() : '';
                     heading = currentModal.attr('data-title');
                 }
                 if (checkedRadio.attr('id') === 'revamp-detl') {
                     const textareaValue = currentModal.find('#revamp-textarea').val();
                     heading = labelText;
                     labelText = textareaValue;
                 }
                 if (checkedRadio.attr('id') === 'others') {
                     const otherValue = currentModal.find('#other-select').val();
                     heading = "Others";
                     labelText = otherValue;
                 }
                 if (heading !== undefined && labelText !== undefined) {

                     requirementData[heading.trim()] = labelText.trim();
                 }
             });


             requirementData['name'] = name;
             requirementData['phone'] = phone;
             requirementData['email'] = email;

             ajaxSubmission(requirementData);
         }


         function ajaxSubmission(requirementData) {

             const csrfToken = $('meta[name="csrf-token"]').attr('content');
             $.ajax({
                 type: 'POST',

                 url: '{{ route('leads.submission') }}',
                 data: {
                     requirementData
                 },
                 headers: {
                     'X-CSRF-TOKEN': csrfToken
                 },
                 success: function(response) {
                     Swal.fire({
                         title: 'Thank You! 😊',
                         text: 'Your requirements have been submitted successfully! We will reach you soon.',
                         icon: 'success',
                         timer: 5000,
                         showConfirmButton: false
                     });

                     setTimeout(function() {
                         $('#leads-modal').modal('hide');
                         $('.modal-backdrop').hide();
                         $('body').removeClass('modal-open');
                     }, 2000);
                 },
                 error: function(error) {

                     Swal.fire({
                         title: 'Oops! 😔',
                         text: 'Something went wrong. Please contact us for support.',
                         icon: 'error',
                         confirmButtonText: 'Okay'
                     });

                     console.error('AJAX error:', error);
                 }
             });
         }
     </script>
 @endpush
