<x-app-layout>

    <head>
        <!-- Event snippet for Sign-up conversion page --> 
        <!--<script> gtag('event', 'conversion', {'send_to': 'AW-16883164413/tgeWCOW41KEaEP3JwvI-'}); </script>-->
        
        <title>Wacontacts - Boost Your Contacts and Viewers</title>
        <meta name="description"
            content="Wacontacts helps you gain viewers, followers and boost your contacts on WhatsApp through effective marketing strategies.">
    </head>
    
    <!-- Meta Pixel Code -->
<!--<script>-->
<!--!function(f,b,e,v,n,t,s)-->
<!--{if(f.fbq)return;n=f.fbq=function(){n.callMethod?-->
<!--n.callMethod.apply(n,arguments):n.queue.push(arguments)};-->
<!--if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';-->
<!--n.queue=[];t=b.createElement(e);t.async=!0;-->
<!--t.src=v;s=b.getElementsByTagName(e)[0];-->
<!--s.parentNode.insertBefore(t,s)}(window,document,'script',-->
<!--'https://connect.facebook.net/en_US/fbevents.js');-->
<!-- fbq('init', '1615388542423962'); -->
<!--fbq('track', 'PageView');-->
<!--fbq('track', 'Lead');-->
<!--</script>-->
<!--<noscript>-->
<!-- <img height="1" width="1" -->
<!--src="https://www.facebook.com/tr?id=1615388542423962&ev=PageView-->
<!--&noscript=1"/>-->
<!--</noscript>-->
<!-- End Meta Pixel Code -->

 <style>
            .button-container {
                display: flex;
                justify-content: space-around;
                align-items: center;
                margin: 20px 0;
                box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
                padding: 10px;
                border-radius: 10px;
            }

            .btn-z {
                /* Oval shape */
                /* padding: 10px 20px; */
                transition: background 0.3s, transform 0.3s;
                /* Animation */
            }

            .btn-active {
                background: linear-gradient(90deg, #6c757d, #adb5bd);
                /* Greenish gradient for active button */
                color: white;
            }

            .btn-inactive {
                background: linear-gradient(90deg, #6c757d, #adb5bd);
                /* Gradient for inactive button */
                color: white;
            }

            .btn-z:hover {
                transform: scale(1.03);
                /* Scale effect on hover */
            }

            .btn-active:hover {
                /* background: linear-gradient(90deg, #198754, #4cae4c); */
                background: linear-gradient(90deg, #198754, #5cb85c);

                /* Darker gradient on hover for active */
            }

            .btn-inactive:hover {
                /* background: linear-gradient(90deg, #5a6268, #868e96); */
                background: linear-gradient(90deg, #198754, #5cb85c);
                /* Darker gradient on hover for inactive */
            }
            
                /* Font Awesome icons */
    .carousel-control-prev-icon,
    .carousel-control-next-icon {
      display: none; /* Hide default Bootstrap icons */
    }

    /* Use Font Awesome icons */
    .carousel-control-prev::before {
      content: "\f104"; /* Font Awesome "previous" icon */
      font-family: "Font Awesome 5 Free"; /* Use the correct font family */
      font-weight: 900; /* Make it bold */
      font-size: 2rem;
      color: white;
    }

    .carousel-control-next::before {
      content: "\f105"; /* Font Awesome "next" icon */
      font-family: "Font Awesome 5 Free"; /* Use the correct font family */
      font-weight: 900; /* Make it bold */
      font-size: 2rem;
      color: white;
    }

     
        </style>

    <section class="profile-container">

        @if ($errors->any())
            @foreach ($errors->all() as $error)
                <div class="alert alert-danger">
                    {{ $error }}
                </div>
            @endforeach
        @endif

        <x-success-message :message="session('success')" />
        <x-error-message :message="session('error')" />
        
        <!-- Notification Popup -->
    <div id="notification-popup"
        style="
position: fixed;
bottom: 20px;
right: 20px;
max-width: 320px;
background: white;
box-shadow: 0 4px 16px rgba(0,0,0,0.15);
border-radius: 12px;
padding: 20px;
z-index: 10000;
font-family: sans-serif;
display: none;
">
        <div style="display: flex; align-items: center; gap: 10px;">
            <img src="{{ asset('assets/images/logo_mow.webp') }}" alt="App Icon"
                style="width: 40px; height: 40px; border-radius: 8px;">
            <strong style="color: #333;">Stay in the loop!</strong>
        </div>
        <p style="font-size: 14px; color: #555; margin-top: 10px;">
            We'd love to send you updates about new features and important news.
        </p>
        <div style="display: flex; justify-content: flex-end; gap: 10px; margin-top: 15px;">
            <button onclick="dismissNotificationPopup()"
                style="
        background: transparent;
        border: none;
        color: #888;
        font-size: 14px;
        cursor: pointer;
    ">Not
                now</button>
            <button onclick="requestNotificationPermission()"
                style="
        background: #4CAF50;
        border: none;
        color: white;
        padding: 8px 12px;
        border-radius: 6px;
        font-size: 14px;
        cursor: pointer;
    ">Get
                Notifications</button>
        </div>
    </div>
        
 <div class="button-container">
            <button id="whatsappChatBtn" class="btn btn-z btn-active" onclick="showPromotions()">WhatsApp Chat</button>
            <button id="groupPromotionsBtn" class="btn btn-z btn-inactive" onclick="showGroupPromotions()">Join Group
            </button>
            <!--<button id="" class="btn btn-z btn-inactive" onclick="requestNotificationPermission()">-->
            <!--    Notification-->
            <!--</button>-->
        </div>  
          
          <div style="display: flex; justify-content: center; align-items: center; gap: 10px; margin-bottom: 20px; flex-wrap: wrap; text-align: center;">
    <div class="dlink" style="display: flex; justify-content: center; align-items: center;">
        <img src="{{ asset('assets/images/logo_mow.webp') }}" alt="Logo" style="height: 28px; vertical-align: middle;">
        <span>Direction to use WaContacts</span>
        <a class="text-danger btn btn-link" href="https://youtu.be/hG62Cl1jrLY" target="_blank" style="display: inline-flex; align-items: center; gap: 6px;">
            <img src="https://upload.wikimedia.org/wikipedia/commons/0/09/YouTube_full-color_icon_(2017).svg" alt="YouTube" style="height: 20px;">
            Check Here
        </a>
    </div>
    
    <div class="dlink" style="display: flex; justify-content: center; align-items: center;">
        <img src="{{ asset('assets/images/autosave app logo.webp') }}" alt="Autosave Logo" style="height: 28px;">
        <span style="font-size: 18px; font-weight: 500;">Auto Contact Saver App</span>
        <button class="text-danger btn btn-link" style="font-size: 18px;" onclick="openInstallModal2()">Download Here</button>
    </div>
</div>

<!-- Media query for small screens -->
<style>
    @media (max-width: 768px) {
        .class="dlink" {
            flex-direction: column !important;
            align-items: center !important;
            gap: 20px;
        }
        .btn-link {
            font-size: 16px;
        }
    }
</style>




          <!-- Floating Modal for App Installation -->
          <div id="installModal2" class="modal" style="
            display: none;
            position: fixed;
            top: 0; left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 9999;
            justify-content: center;
            align-items: center;
          ">
            <div class="modal-dialog modal-dialog-centered" style="max-width: 400px; width: 90%;">
              <div class="modal-content" style="
                background: #fff;
                padding: 25px 20px;
                border-radius: 12px;
                box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
                position: relative;
              ">
                <span class="close" onclick="closeInstallModal2()" style="
                  position: absolute;
                  top: 15px;
                  right: 20px;
                  cursor: pointer;
                  font-size: 28px;
                  color: #999;
                ">&times;</span>

                <div style="text-align: center;">
                  <h2 style="font-weight: bold; color: #333;">Download Auto Contact Saver <br> (Android App) </h2>
                  <img src="{{ asset('assets/images/autosave app logo.webp') }}" alt="App Logo" style="max-width: 100px; margin: 15px auto;">
                  <p style="color: red; font-weight: 600;">You will be charged 5000 Points for this download</p>
                  <p style="color: #555; margin-top: 10px;">✔ Auto-save unknown numbers from WhatsApp, calls, and messages.</p>
                  <p style="color: #555;">✔ Organize contacts into groups instantly.</p>
                  <p style="color: #555;">✔ Avoid losing important leads & connections.</p>
                  <form action="{{ url('/process-payment') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-success bg-gradient" style="
                    width: 100%;
                    padding: 12px 0;
                    font-size: 16px;
                    font-weight: bold;
                    border-radius: 8px;
                    margin-top: 15px;
                  ">Pay & Download</button>
                </form>
                </div>

                <div style="text-align: center; margin-top: 20px;">
                  <small style="color: #888;">Need help? <a href="https://t.me/+2347089837965" style="color: #007bff;">Contact support</a></small>
                </div>
              </div>
            </div>
          </div>


        <script>
            function openInstallModal() {
                document.getElementById('installModal').style.display = 'flex';
            }

            function closeInstallModal() {
                document.getElementById('installModal').style.display = 'none';
            }
            
              function openInstallModal2() {
                document.getElementById('installModal2').style.display = 'flex';
            }

            function closeInstallModal2() {
                document.getElementById('installModal2').style.display = 'none';
            }
        </script>
     

            <div id="promotionsSection">
            <div class="profile-cards">
                    
            <div class="profile-card ">
                <div class="flex item-center justify-center">
                   <img class="" style="width: 60px; height: 60px; !important" alt="User avatar"
                    src="{{ auth()->user()->gender === 'Male' ? asset('assets/images/male-avatar.webp') : asset('assets/images/female-avatar.webp') }}" alt="User Avatar" />
                </div>
                <p style="">Welcome! {{ Auth::user()->username }} <br>Add New Contacts and Promote Your Business</p>
                    <a class="btn btn-success d-block" href="{{ route('promotion.index') }}">Create Promotion</a>
            </div>
            @foreach ($promotions as $index => $promotion)
                <div class="profile-card p-2" id="promotion">

                    <div class="flex">
                        <a href="#" data-bs-toggle="modal" data-bs-target="#imageModal{{ $index }}">
                            <img class="mainimage" style="width: 60px; height: 60px; !important  " alt="User avatar" src="{{ asset($promotion->image) }}"  />
                        </a>

                        <!-- Modal -->
                        <div class="modal fade" id="imageModal{{ $index }}" tabindex="-1" role="dialog"
                            aria-labelledby="imageModalLabel{{ $index }}" aria-hidden="true">
                            <div class="modal-dialog" role="document">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="imageModalLabel{{ $index }}">Image Preview
                                        </h5>
                                        <button type="button" class="close" data-bs-dismiss="modal"
                                            aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                    </div>
                                    <div class="modal-body">
                                        <img style="width: 300px; height: 300px;" src="{{ asset($promotion->image) }}"
                                            alt="">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="flex items-center ml_20">
                            <P class="text-dark">{{ $promotion->name }}</P>
                        </div>
                    </div>
                    <div class="flex2">
                        <p class="promotion-description" id="description-{{ $promotion->id }}">
                            @if (strlen($promotion->description) > 100)
                                <span class="limit">{{ substr($promotion->description, 0, 100) }}
                                    <a href="#" class="read-more text-primary"
                                        onclick="toggleDescription(event, '{{ $promotion->id }}')">Read More</a>
                                </span>
                                <span class="full-description" style="display:none;">{{ $promotion->description }}
                                    <a href="#" class="read-more text-primary"
                                        onclick="toggleDescription(event, '{{ $promotion->id }}')">Read less</a>
                                </span>

                                <!-- Full description hidden -->
                            @else
                                {{ $promotion->description }}
                            @endif
                        </p>

                    </div>

                    <div class="add-button">
                        <div onclick="openModal({{ $index }})" class="add-btn btn border border-success text-success">
                            Add Contact <img src="{{ asset('assets/images/wacoin.webp') }}" alt="WaPoints" style="height: 28px; margin-left: 5px;">  +10 
                        </div>
                    </div>
                </div>

                <div id="AddModal{{ $index }}" class="modal">
                    <div class="profile-card-modal">
                    <span class="close" onclick="closeModal({{ $index }})">&times;</span>
                        <h3>
                            <u><b>Save Contact</b></u>
                        </h3>
                        <div class="flex1-modal">
                            <img style="width: 60px; height: 60px; !important" alt="User avatar" height="60"
                                src="{{ asset($promotion->image) }}" width="60" />
                        </div>

                        <p class="flex2-modal">
                            Save As: <span class="text-dark">{{ $promotion->name }}</span>
                        </p><br>
                         <form id="addContactForm" action="{{ route('add.contact') }}" method="POST">
    @csrf
    <input type="hidden" name="promotion_id" value="{{ $promotion->id }}">
    <input type="hidden" name="external_link" value="https://wa.me/{{ $promotion->phone }}?text=Save+As+{{ Auth::user()->username }}">
    <button type="submit" class="btn btn-success">Add Contact</button>
</form>
                    </div>
                </div>
            @endforeach
                        </div>
                                                </div>


            <div id="groupPromotionsSection" style="display:none;">
            <div class="profile-cards">
             @foreach ($grouppromotions as $index => $promotion)
                <div class="profile-card p-2" id="grouppromotion">

                    <div class="flex">
                        <a href="#" data-bs-toggle="modal" data-bs-target="#groupimageModal{{ $index }}">
                            <img class="mainimage" style="width: 60px; height: 60px; !important  " alt="User avatar" src="{{ asset($promotion->image) }}" height"60px" />
                        </a>

                        <div class="flex items-center ml_20">
                            <P class="text-dark">{{ $promotion->name }}</P>
                        </div>
                    </div>
                    <div class="flex2">
                        <p class="promotion-description" id="description-{{ $promotion->id }}">
                            @if (strlen($promotion->description) > 100)
                                <span class="limit">{{ substr($promotion->description, 0, 100) }}
                                    <a href="#" class="read-more text-primary"
                                        onclick="toggleDescription(event, '{{ $promotion->id }}')">Read More</a>
                                </span>
                                <span class="full-description" style="display:none;">{{ $promotion->description }}
                                    <a href="#" class="read-more text-primary"
                                        onclick="toggleDescription(event, '{{ $promotion->id }}')">Read less</a>
                                </span>

                                <!-- Full description hidden -->
                            @else
                                {{ $promotion->description }}
                            @endif
                        </p>

                    </div>

                    <div class="add-button">
                        <div class="add-btn btn border border-success text-success" data-bs-toggle="modal"
                            data-bs-target="#joinGroupModal{{ $index }}">
                            Join Group <img src="{{ asset('assets/images/wacoin.webp') }}" alt="WaPoints" style="height: 28px; margin-left: 5px;"> 
                            +20 
                        </div>
                    </div>

                    {{-- group image model --}}
                    <div class="modal fade" id="groupimageModal{{ $index }}" tabindex="-1" role="dialog"
                            aria-labelledby="groupimageModalLabel{{ $index }}" aria-hidden="true">
                            <div class="modal-dialog" role="document">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="groupimageModalLabel{{ $index }}">Image Preview
                                        </h5>
                                        <button type="button" class="close" data-bs-dismiss="modal"
                                            aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                    </div>
                                    <div class="modal-body">
                                        <img style="width: 300px; height: 300px;" src="{{ asset($promotion->image) }}"
                                            alt="">
                                    </div>
                                </div>
                            </div>
                        </div>

                    <!-- Join Group Modal -->
                    <div class="modal fade" id="joinGroupModal{{ $index }}" tabindex="-1" role="dialog"
                        aria-labelledby="joinGroupModalLabel{{ $index }}" aria-hidden="true">
                        <div class="modal-dialog" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="joinGroupModalLabel{{ $index }}">Join Group
                                    </h5>
                                    <button type="button" class="close" data-bs-dismiss="modal"
                                        aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <div class="flex1-modal">
                                        <img style="width: 60px; height: 60px;" alt="User avatar"
                                            src="{{ asset($promotion->image) }}" />
                                    </div>
                                    <p class="flex2-modal">
                                        Join: <span class="text-dark">{{ $promotion->name }}</span>
                                    </p><br>
       <form id="joinGroupForm" action="{{ route('join.group') }}" method="POST">
    @csrf
    <input type="hidden" name="grouppromotion_id" value="{{ $promotion->id }}">
    <input type="hidden" name="external_link" value="{{ $promotion->link }}">
    <button type="submit" class="btn btn-success">Join Group</button>
</form>

                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            @endforeach
                        </div>
        </div>
                                </div>

    <!-- Floating Modal for App Installation -->
        <div id="installModal" class="modal" style="display: flex; justify-content: center; align-items: center; display: none;">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content" style="padding: 20px; border-radius: 8px; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);">
                    <span class="close" onclick="closeInstallModal()" style="cursor: pointer; font-size: 24px;">&times;</span>
                     <h1 style="text-align: center; color: #333 font-weight: bold;">Welcome to Wacontacts!</h1>
                        <p style="text-align: center; color: #555; font-size: 16px; line-height: 1.6;">
                            ✨ Discover new people and start chatting instantly<br>
                            ⭐ Earn points as you interact and explore the community<br>
                            📢 Use your points to promote yourself and gain more visibility<br>
                            💳 Or simply top up your wallet to boost yourself faster<br><br>
                            <strong>Get the most out of Wacontacts—download the app now for better experience!</strong>
                        </p>
                    <button id="install-btn" class="btn btn-success bg-success bg-gradient" style="width: 100%; padding: 10px; font-size: 16px;" onclick="showInstallSteps()">Install Now</button>
                </div>
            </div>
        </div>
    
        <div id="smallInstallPrompt" style="display: flex; position: fixed; bottom: 20px; right: 20px; align-items: center; justify-content: center; flex-direction: column; background: white; border: 1px solid #ccc; border-radius: 5px; padding: 10px; box-shadow: 0 2px 5px rgba(0, 0, 0, 0.3); z-index: 1000;">
            
            <img src="{{ asset('pwa/icons/ios/80.png') }}" alt="Logo" style="width: 50px; height: 50px; display: flex; ">
            <button id="small-install-btn" class="btn btn-success" style="margin-left: 5px;" onclick="showInstallSteps()">Install Now</button>
        </div>
        
        <div id="installSteps" class="modal" style="display: none;">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content" style="padding: 20px; border-radius: 8px; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);">
                                            <span class="close" onclick="closeInstallSteps()" style="cursor: pointer; font-size: 24px;">&times;</span>
                                            <h2 style="text-align: center; font-size: 25px; font-weight: bold; color: black;">Iphone Installation</h2> <br>
                                            <div id="carouselExampleDark" class="carousel carousel-dark slide" data-ride="carousel">
                                                <div class="carousel-indicators">
                                                    <button type="button" data-bs-target="#carouselExampleDark" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
                                                    <button type="button" data-bs-target="#carouselExampleDark" data-bs-slide-to="1" aria-label="Slide 2"></button>
                                                    <button type="button" data-bs-target="#carouselExampleDark" data-bs-slide-to="2" aria-label="Slide 3"></button>
                                                </div>
                                                <div class="carousel-inner">
                                                    <div class="carousel-item active" data-bs-interval="10000">
                                                        <img src="{{ asset('assets/images/step_1.webp') }}" class="d-block w-100" alt="Step 1">
                                                                                            <div style="text-align: center">Step 1</div>

                                                    </div>
                                                    <div class="carousel-item" data-bs-interval="2000">
                                                        <img src="{{ asset('assets/images/step_2.webp') }}" class="d-block w-100" alt="Step 2">
                                                                                            <div style="text-align: center">Step 2</div>

                                                    </div>
                                                    <div class="carousel-item">
                                                        <img src="{{ asset('assets/images/step_3.webp') }}" class="d-block w-100" alt="Step 3">
                                                                                            <div style="text-align: center">Step 3</div>

                                                    </div>
                                                </div>
                                                <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleDark" data-bs-slide="prev">
                                                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                                    <span class="visually-hidden">Previous</span>
                                                </button>
                                                <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleDark" data-bs-slide="next">
                                                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                                    <span class="visually-hidden">Next</span>
                                                </button>
                                            </div>

                                        </div>
                                    </div>
                                </div>
    </section>

    <script>
    
     function showPromotions() {
            document.getElementById('promotionsSection').style.display = 'block';
            document.getElementById('groupPromotionsSection').style.display = 'none';
        }

        function showGroupPromotions() {
            document.getElementById('promotionsSection').style.display = 'none';
            document.getElementById('groupPromotionsSection').style.display = 'block';
        }
    
        function toggleDescription(event, promotionId) {
            event.preventDefault();
            const descriptionElement = document.getElementById('description-' + promotionId);
            const fullDescription = descriptionElement.querySelector('.full-description');
            const shortDescription = descriptionElement.querySelector('.limit');

            if (fullDescription.style.display === 'none') {
                fullDescription.style.display = 'inline'; // Show full description
                shortDescription.style.display = 'none'; // Show shot description
            } else {
                fullDescription.style.display = 'none'; // Hide full description
                shortDescription.style.display = 'inline'; // Show shot description
            }
        }
        
         function showInstallSteps() {
            document.getElementById('installSteps').style.display = 'block';
        }

        function closeInstallSteps() {
            document.getElementById('installSteps').style.display = 'none';
        }
        
          function isPwaInstalled() {
            return window.matchMedia('(display-mode: standalone)').matches || window.navigator.standalone === true;
        }

        document.addEventListener("DOMContentLoaded", function() {
            if (isPwaInstalled()) {
                document.getElementById('smallInstallPrompt').style.display = 'none';
            }
        });
    </script>
    <script>
        let deferredPrompt;

        window.addEventListener('beforeinstallprompt', (event) => {
            event.preventDefault();
            deferredPrompt = event;
            if (localStorage.getItem('installModalClosed') === 'true') {
               
                document.getElementById('installModal').style.display = 'none'; // Show install modal
            }
        });

        function closeInstallModal() {
            document.getElementById('installModal').style.display = 'none';
            document.getElementById('smallInstallPrompt').style.display = 'block';
            localStorage.setItem('installPromptShown', 'true');
            localStorage.setItem('installModalClosed', 'true'); // Set flag to indicate modal was closed
        }
        
        document.getElementById('install-btn').addEventListener('click', () => {
            if (deferredPrompt) {
                deferredPrompt.prompt();
                deferredPrompt.userChoice.then((choiceResult) => {
                    if (choiceResult.outcome === 'accepted') {
                        console.log('User accepted the A2HS prompt');
                    } else {
                        console.log('User dismissed the A2HS prompt');
                    }
                    deferredPrompt = null;
                });
            }
        });

        document.getElementById('small-install-btn').addEventListener('click', () => {
            if (deferredPrompt) {
                deferredPrompt.prompt();
                deferredPrompt.userChoice.then((choiceResult) => {
                    if (choiceResult.outcome === 'accepted') {
                        console.log('User accepted the A2HS prompt');
                    } else {
                        console.log('User dismissed the A2HS prompt');
                    }
                    deferredPrompt = null;
                });
            }
        });

        
    </script>
    
//     <script>
//     function showNotificationPopup() {
//         // Only show if permission hasn't been granted
//         if (Notification.permission !== 'granted') {
//             setTimeout(() => {
//                 document.getElementById('notification-popup').style.display = 'block';
//             }, 3000); // Optional delay
//         }
//     }

//     function dismissNotificationPopup() {
//         document.getElementById('notification-popup').style.display = 'none';
//     }

//     function requestNotificationPermission() {
//         Notification.requestPermission().then(permission => {
//             if (Notification.permission === 'granted') {
                
//                 alert("You're subscribed to notifications!");
//             } else {
//                 alert("You won't receive notifications.");
//             }
//             dismissNotificationPopup();
//         });
//     }

//     // Always run on page load
//     window.addEventListener('load', showNotificationPopup);
// </script>


    
</x-app-layout>
