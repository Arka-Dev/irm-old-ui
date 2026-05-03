
<?php $this->view->partial('common/_header'); ?>
<?php $this->view->partial('welcome/_slider'); ?>

<div class="ex-basic-1 pt-4 animate__animated animate__bounceIn animate__delay-1s animate__slow">
    <div class="container text-justify px-1 sm:px-8 xl:px-32">
        <div class="p-5 mb-8 grid grid-cols-1 sm:grid-cols-1 md:grid-cols-2 lg:grid-cols-2 xl:grid-cols-2 gap-3">
            <div class="rounded-lg bg-neutral-100 p-6 text-neutral-700 shadow-lg dark:bg-neutral-600 dark:text-neutral-200 dark:shadow-black/30 hover:animate-bounce tukiDhappa hover:animate__delay-2s focus:animate__delay-2s hover:animate__pulse">
                <h2 class="mb-5 text-3xl font-semibold">Meet the Team</h2>
                <p>
                Our well experienced doctors are committed unequivocally to treat patients. Their ability and agility are beyond expectations. They remain completely and irrevocably committed to the need of patients to the maximum extent possible.<br/>
                    <div class="text-center mt-4"><a class="btn-solid-lg btn-white" href="<?php echo base_url('ins/our_team'); ?>"><i class="fa fab fa-users"></i>Our Team</a></div>
                </p>
            </div>
            <div class="rounded-lg bg-neutral-100 p-6 text-neutral-700 shadow-lg dark:bg-neutral-600 dark:text-neutral-200 dark:shadow-black/30 hover:animate-bounce tukiDhappa">
                <h2 class="mb-5 text-3xl font-semibold">Facilities</h2>
                <p>
                Under the same roof at IRM, patients will get facilities of Imaging Unit, Blood Lab, IVF Lab, Pharmacy etc.
                <div class="text-center mt-4"><a class="btn-solid-lg btn-white" href="<?php echo base_url('ins/services'); ?>"><i class="fa fab fa-medkit"></i>Our Services</a></div>
                </p>
            </div>
            <div class="rounded-lg bg-neutral-100 p-6 text-neutral-700 shadow-lg dark:bg-neutral-600 dark:text-neutral-200 dark:shadow-black/30 hover:animate-bounce tukiDhappa">
                <h2 class="mb-5 text-3xl font-semibold">Costing</h2>
                <p>
                Our Treatment cost is less than three times the other Infertility Centre’s average charges which is affordable by all type of patients.
                <!-- <div class="text-center mt-4"><a class="btn-solid-lg btn-white" href="<?php //echo base_url('appointment/booking'); ?>"><i class="fa fab fa-calendar"></i>Book an Appointment</a></div> -->
                </p>
            </div>
            <div class="rounded-lg bg-neutral-100 p-6 text-neutral-700 shadow-lg dark:bg-neutral-600 dark:text-neutral-200 dark:shadow-black/30 hover:animate-bounce tukiDhappa">
                <h2 class="mb-5 text-3xl font-semibold">Our Success Rate</h2>
                <p>
                    <ul class="list-decimal">
                        <li class="list-outside">Till date approximately 5000 nos. of IVF babies conceived and delivered.</li>
                        <li class="list-outside"> Pregnancy rate through IVF 42-47%</li>
                        <li class="list-outside">Pregnancy rate through IUI 18–20%</li>
                        <li class="list-outside">Pregnancy through medication – 15-17%</li>
                    </ul>
                    <!-- <div class="text-center mt-4"><a class="btn-solid-lg btn-white" href="<?php //echo base_url('appointment/booking'); ?>"><i class="fa fab fa-archive"></i>Ask an Expert</a></div> -->
                </p>
            </div>
        </div>
    </div>
</div>

<!-- <div class="ex-basic-1 pt-4">
    <div class="container text-justify px-1 sm:px-8 xl:px-32">
        <div class="w-full p-1 md:p-2">
            <img
            alt="gallery"
            class="block h-full w-full rounded-lg object-cover object-center"
            src="<?php //echo base_url('assets/images/invitation_details.jpg'); ?>" />
        </div>
    </div>
</div> -->
 <!-- Introduction -->
<div class="pt-4 pb-1 text-center animate__animated animate__fadeInLeft animate__delay-1s animate__slow">
    <div class="container px-4 sm:px-8 xl:px-4">
        <h2 class="mt-4 text-center">SERVICES PROVIDED BY US</h2>
    </div> <!-- end of container -->
</div>
<!-- end of introduction -->

<!-- Features -->
<a href="<?php echo base_url('ins/services'); ?>" class="">
<div id="features" class="cards-1 px-1 animate__animated animate__fadeInLeft animate__delay-1s animate__slow">
    <div class="container px-4 sm:px-8 xl:px-4">

        <!-- Card -->
        <div class="card">
            <div class="card-image">
                <img src="<?php echo base_url("assets/images/sirinch.png"); ?>" alt="sirinch" />
            </div>
            <div class="card-body">
                <h5 class="card-title">IVF and ICSI</h5>
                <!-- <p class="mb-4">You sales force can use the app on any smartphone platform without compatibility issues</p> -->
            </div>
        </div>
        <!-- end of card -->

        <!-- Card -->
        <div class="card">
            <div class="card-image">
                <img src="<?php echo base_url("assets/images/ivf.png"); ?>" alt="IVF" />
            </div>
            <div class="card-body">
                <h5 class="card-title">IUI</h5>
                <!-- <p class="mb-4">Works smoothly even on older generation hardware due to our optimization efforts</p> -->
            </div>
        </div>
        <!-- end of card -->

        <!-- Card -->
        <div class="card">
            <div class="card-image">
                <img src="<?php echo base_url("assets/images/brain.png"); ?>" alt="brain" />
            </div>
            <div class="card-body">
                <h5 class="card-title">Ovulation induction</h5>
                <!-- <p class="mb-4">Optimized code and innovative technology insure no delays and ultra-fast responsiveness</p> -->
            </div>
        </div>
        <!-- end of card -->

        <!-- Card -->
        <div class="card">
            <div class="card-image">
                <img src="<?php echo base_url("assets/images/meter.png"); ?>" alt="meter" />
            </div>
            <div class="card-body">
                <h5 class="card-title">Male infertility<br>&nbsp;</h5>
                <!-- <p class="mb-4">Choose from one of the 40 languages that come pre-installed and start selling smarter</p> -->
            </div>
        </div>
        <!-- end of card -->

        <!-- Card -->
        <div class="card">
            <div class="card-image">
                <img src="<?php echo base_url("assets/images/fem-body.png"); ?>" alt="general infertility treatment for female" />
            </div>
            <div class="card-body">
                <h5 class="card-title">General infertility treatment</h5>
                <!-- <p class="mb-4">Don't worry about future costs, pay once and receive all future updates at no extra cost</p> -->
            </div>
        </div>
        <!-- end of card -->

        <!-- Card -->
        <div class="card">
            <div class="card-image">
                <img src="<?php echo base_url("assets/images/stetho.png"); ?>" alt="preconception counselling " />
            </div>
            <div class="card-body">
                <h5 class="card-title">Pre conception counselling</h5>
                <!-- <p class="mb-4">Register the app and get acces to knowledge and ideas from the Pavo online community</p> -->
            </div>
        </div>
        <!-- end of card -->
        
        <!-- Card -->
        <div class="card">
            <div class="card-image">
                <img src="<?php echo base_url("assets/images/male.png"); ?>" alt="general infertility treatment for male" />
            </div>
            <div class="card-body">
                <h5 class="card-title">Genetic counselling<br>&nbsp;</h5>
                <!-- <p class="mb-4">Register the app and get acces to knowledge and ideas from the Pavo online community</p> -->
            </div>
        </div>
        <!-- end of card -->
        <!-- Card -->
        <div class="card">
            <div class="card-image">
                <img src="<?php echo base_url("assets/images/prega.png"); ?>" alt="obstetrics" />
            </div>
            <div class="card-body">
                <h5 class="card-title">Obstetrics<br>&nbsp;</h5>
                <!-- <p class="mb-4">Register the app and get acces to knowledge and ideas from the Pavo online community</p> -->
            </div>
        </div>
        <!-- end of card -->

        <!-- Card -->
        <div class="card">
            <div class="card-image">
                <img src="<?php echo base_url("assets/images/kanchi-churi.png"); ?>" alt="laparoscopic and other surgical treatments" />
            </div>
            <div class="card-body">
                <h5 class="card-title">Laparoscopy and other surgical treatments</h5>
                <!-- <p class="mb-4">Register the app and get acces to knowledge and ideas from the Pavo online community</p> -->
            </div>
        </div>
        <!-- end of card -->
    </div> <!-- end of container -->
</div> <!-- end of cards-1 -->
<!-- end of features -->
</a>

<div
  data-te-modal-init
  class="fixed left-0 top-0 z-[1055] hidden h-full w-full overflow-y-auto overflow-x-hidden outline-none"
  id="exampleModalCenter"
  tabindex="-1"
  aria-labelledby="exampleModalCenterTitle"
  aria-modal="true"
  role="dialog">
  <div
    data-te-modal-dialog-ref
    class="pointer-events-none relative w-auto translate-y-[-50px] opacity-0 transition-all duration-300 ease-in-out min-[576px]:mx-auto min-[576px]:mt-7 min-[576px]:max-w-[500px] min-[992px]:max-w-[800px] min-[1200px]:max-w-[1140px]">
    <div
      class="pointer-events-auto relative flex w-full flex-col rounded-md border-none bg-white bg-clip-padding text-current shadow-lg outline-none dark:bg-neutral-600">
      <div
        class="flex flex-shrink-0 items-center justify-between rounded-t-md border-b-2 border-neutral-100 border-opacity-100 p-4 dark:border-opacity-50">
        <!--Modal title-->
        <h5
          class="text-xl font-medium leading-normal text-neutral-800 dark:text-neutral-200"
          id="exampleModalScrollableLabel">
          Invitation
        </h5>
        <!--Close button-->
        <button
          type="button"
          class="box-content rounded-none border-none hover:no-underline hover:opacity-75 focus:opacity-100 focus:shadow-none focus:outline-none"
          data-te-modal-dismiss
          aria-label="Close">
          <svg
            xmlns="http://www.w3.org/2000/svg"
            fill="none"
            viewBox="0 0 24 24"
            stroke-width="1.5"
            stroke="currentColor"
            class="h-6 w-6">
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              d="M6 18L18 6M6 6l12 12" />
          </svg>
        </button>
      </div>

      <!--Modal body-->
      <div class="relative p-4">
        <img src="<?php echo base_url('assets/images/invitation_card.jpg'); ?>" class="block h-full w-full rounded-lg object-cover object-center">
      </div>

      <!--Modal footer-->
      <div
        class="flex flex-shrink-0 flex-wrap items-center justify-end rounded-b-md border-t-2 border-neutral-100 border-opacity-100 p-4 dark:border-opacity-50">
        <button
          type="button"
          class="inline-block rounded bg-primary-100 px-6 pb-2 pt-2.5 text-xs font-medium uppercase leading-normal text-primary-700 transition duration-150 ease-in-out hover:bg-primary-accent-100 focus:bg-primary-accent-100 focus:outline-none focus:ring-0 active:bg-primary-accent-200"
          data-te-modal-dismiss
          data-te-ripple-init
          data-te-ripple-color="light">
          Close
        </button>
      </div>
    </div>
  </div>
</div>
<button
    type="button"
    data-te-toggle="modal"
    data-te-target="#exampleModalCenter"
    data-te-ripple-init
    id="hobe_model"
    data-te-ripple-color="light" style="display: none;">
  </button>