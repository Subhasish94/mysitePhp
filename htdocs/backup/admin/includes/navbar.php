 <nav class="navbar custom-navbar">
     <button class="toggle-btn" id="sidebar-toggle"><i class="fas fa-bars"></i></button>
     <b class="text-cyan">Time :<span class="clock-display" id="live-clock"> </span>

     </b>
     <div class="dropdown profile-dropdown-container">

         <a href="#" class="profile-btn dropdown-toggle" id="profileDropdown" data-bs-toggle="dropdown"
             aria-expanded="false">
             <img src="assets/images/logo.png" alt="Admin" class="profile-img">
             <span class="d-none d-sm-inline">Admin User</span>
         </a>
         <ul class="dropdown-menu dropdown-menu-dark profile-menu" aria-labelledby="profileDropdown">
             <li><a class="dropdown-item" href="#"><i class="fas fa-user-circle fa-fw me-2"></i> Personal
                     Info</a></li>
             <li class="dropend">
                 <a class="dropdown-item dropdown-toggle" href="#" id="securityDropdown"
                     data-bs-toggle="dropdown" aria-expanded="false"><i class="fas fa-shield-alt fa-fw me-2"></i>
                     Security</a>
                 <ul class="dropdown-menu dropdown-menu-dark profile-menu" aria-labelledby="securityDropdown">
                     <li><a class="dropdown-item" href="#">Change Password</a></li>
                     <li><a class="dropdown-item" href="#">View Logins</a></li>
                 </ul>
             </li>
             <li>
                 <hr class="dropdown-divider">
             </li>
             <li><a class="dropdown-item" href="logout.php"><i class="fas fa-sign-out-alt fa-fw me-2"></i> Logout</a></li>
         </ul>
     </div>
 </nav>

 <style>
     /* Clock Styling and Animation */
     .clock-display {
         font-size: 1.4rem;
         font-weight: bold;
         color: var(--primary);
         font-family: 'Consolas', monospace;
         padding: 5px 10px;
         /* Added margin to separate AM/PM text slightly */
         margin-right: 5px;
     }

     /* Style for the AM/PM indicator */
     .ampm-indicator {
         font-size: 0.8em;
         /* Smaller font size for AM/PM */
         margin-left: 5px;
         color: var(--primary-dark);
     }

     /* Define the blinking animation */
     @keyframes blink-animation {

         0%,
         100% {
             opacity: 1;
         }

         50% {
             opacity: 0;
         }
     }

     /* Apply the animation to the colon class */
     .colon {
         animation: blink-animation 1s steps(1, start) infinite;
         color: var(--primary-dark);
     }
 </style>
 <script>
     /* --- Updated JavaScript Logic (12-Hour AM/PM) --- */
     function updateClock() {
         const now = new Date();

         // Get 24-hour time
         let hours = now.getHours();
         const minutes = now.getMinutes().toString().padStart(2, '0');
         const seconds = now.getSeconds().toString().padStart(2, '0');

         // Determine AM or PM
         const ampm = hours >= 12 ? 'PM' : 'AM';

         // Convert to 12-hour format: 0 becomes 12, 13 becomes 1, etc.
         hours = hours % 12;
         hours = hours ? hours : 12; // The hour '0' should be '12'

         // Pad the 12-hour display hour with a leading zero if needed (e.g., 09)
         const displayHours = hours.toString().padStart(2, '0');

         // Define the animated colon HTML element
         const animatedColon = '<span class="colon">:</span>';
         const ampmIndicator =`<span class="ampm-indicator">${ampm}</span>`;

         // Construct the time string with the animated colons and AM/PM indicator
         const timeString =
             `${displayHours}${animatedColon}${minutes}${animatedColon}${seconds}${ampmIndicator}`;

         // Update the clock element's inner HTML
         document.getElementById('live-clock').innerHTML = timeString;
     }

     // 1. Run the function immediately
     updateClock();

     // 2. Set interval to run the function every 1 second (1000ms)
     setInterval(updateClock, 1000);
 </script>