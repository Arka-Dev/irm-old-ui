<!-- Navigation -->
<nav class="navbar fixed-top">
    <div class="container sm:px-4 lg:px-8 flex flex-wrap items-center justify-between lg:flex-nowrap">
        
        <!-- Text Logo - Use this if you don't have a graphic logo -->
        <!-- <a class="text-gray-800 font-semibold text-3xl leading-4 no-underline page-scroll" href="index.html">Pavo</a> -->

        <!-- Image Logo -->
        <a class="inline-block mr-4 py-0.5 mt-1 text-xl whitespace-nowrap hover:no-underline focus:no-underline header-logo" href="<?php echo base_url('appointment/booking'); ?>">
            <img src="<?php echo base_url('assets/images/logo.png'); ?>" alt="alternative" class="h-20 inline" />
            <h4 class="inline vertical-align:baseline">Institute of Reproductive Medicine</h4>
        </a>

        <button class="background-transparent rounded text-xl leading-none hover:no-underline focus:no-underline lg:hidden lg:text-gray-400" type="button" data-toggle="offcanvas">
            <span class="navbar-toggler-icon inline-block w-8 h-8 align-middle"></span>
        </button>
        <?php
          $route = '';
          switch($this->uri->segment(1)){
            case 'ins':{
                switch($this->uri->segment(2)){
                    case 'about_us':
                        $route = 'about';
                        break 2;
                    case 'useful_info':
                        $route = 'usefulinfo';
                        break 2;
                    case 'team':
                        $route = 'team';
                        break 2;
                    case 'services':
                        $route = 'services';
                        break 2;
                    case 'our_team':
                        $route = 'team';
                        break 2;
                    case 'bulletin':
                        $route = 'bulletin';
                        break 2;
                    case 'research':
                        $route = 'research';
                        break 2;
                    case 'contact_us':
                        $route = 'contact';
                        break 2;
                }
                break;
            }
            case 'feedback':{
                switch($this->uri->segment(2)){
                    case 'complaint':
                        $route = 'complaint';
                        break 2;
                    case 'reviews':
                        $route = 'reviews';
                        break 2;
                }
                break;
            }
            case '':
            case '/':
            default:
              $route = 'home';
              break;
          }
        ?>
        <div class="navbar-collapse offcanvas-collapse lg:flex lg:flex-grow lg:items-center" id="navbarsExampleDefault">
            <ul class="pl-0 mt-3 mb-2 ml-auto flex flex-col list-none lg:ml-20 lg:mt-0 lg:mb-0 lg:flex-row">
                <li>
                    <a class="nav-link page-scroll <?php echo $route==='home' ? 'active': ''; ?>" href="<?php echo base_url(); ?>">Home <span class="sr-only">(current)</span></a>
                </li>
                <li class="dropdown">
                    <a class="nav-link dropdown-toggle 
                        <?php echo  $route==='about' || 
                                    $route==='usefulinfo' ||
                                    $route==='team' ||
                                    $route==='founder' ||
                                    $route==='complaint'
                                    ? 'active': ''; 
                        ?>" href="#" id="dropdown01" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">IRM</a>
                    <div class="dropdown-menu" aria-labelledby="dropdown01">
                        <a class="dropdown-item page-scroll <?php echo $route==='about' ? 'active': ''; ?>" href="<?php echo base_url('ins/about_us'); ?>">About IRM</a>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item page-scroll <?php echo $route==='usefulinfo' ? 'active': ''; ?>" href="<?php echo base_url('ins/useful_info'); ?>">Useful Information</a>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item page-scroll <?php echo $route==='team' ? 'active': ''; ?>" href="<?php echo base_url('ins/our_team'); ?>">Our Team</a>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item page-scroll <?php echo $route==='founder' ? 'active': ''; ?>" href="<?php echo base_url('ins/founder'); ?>">Founder</a>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item page-scroll <?php echo $route==='complaint' ? 'active': ''; ?>" href="<?php echo base_url('feedback/complaint'); ?>">Raise Complaint</a>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item page-scroll <?php echo $route==='reviews' ? 'active': ''; ?>" href="<?php echo base_url('feedback/reviews'); ?>">Our Reviews</a>
                    </div>
                </li>
                <li>
                    <a class="nav-link page-scroll <?php echo $route==='services' ? 'active': ''; ?>" href="<?php echo base_url('ins/services'); ?>">Services</a>
                </li>
                <!-- <li>
                    <a class="nav-link page-scroll" href="#pricing">Founder</a>
                </li> -->
                <li class="dropdown">
                    <a class="nav-link dropdown-toggle <?php echo  $route==='bulletin' || $route==='research'
                                    ? 'active': ''; 
                        ?>" href="<?php echo base_url('ins/research'); ?>" id="dropdown02" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Research</a>
                    <div class="dropdown-menu" aria-labelledby="dropdown02">
                        <a class="dropdown-item page-scroll" href="<?php echo base_url('ins/research'); ?>">Research</a>
                        <div class="dropdown-divider"></div>
                        <!-- <a class="dropdown-item page-scroll" href="<?php //echo base_url('ins/research'); ?>">Basic & allied science Research</a> -->
                        <!-- <div class="dropdown-divider"></div> -->
                        <a class="dropdown-item page-scroll" href="<?php echo base_url('assets/pdf/Publication.pdf'); ?>" target="_blank">Publications</a>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item page-scroll <?php echo $route==='bulletin' ? 'active': ''; ?>" href="<?php echo base_url('ins/bulletin'); ?>">Bulletins</a>
                    </div>
                </li>
                <li>
                    <a class="nav-link page-scroll <?php echo  $route==='contact'? 'active': ''; ?>" href="<?php echo base_url('ins/contact_us'); ?>">Contact Us</a>
                </li>
            </ul>
            <span class="block lg:ml-3.5">
                <a class="no-underline" href="tel:03323215125">
                    <i class="fab fa fa-phone text-indigo-600 hover:text-pink-500 text-xl transition-all duration-200"></i>
                    033 2321 5125
                </a>
                /
                <a class="no-underline" href="tel:03323215127">
                    27
                </a>
                <a class="no-underline justify-center inline-block" href="tel:+918420920232">
                    <i class="fab fa fa-phone text-indigo-600 hover:text-pink-500 text-xl transition-all duration-200"></i>
                    +91 84209 20232
                </a>
            </span>
        </div> <!-- end of navbar-collapse -->
    </div> <!-- end of container -->
</nav> <!-- end of navbar -->
<!-- end of navigation -->