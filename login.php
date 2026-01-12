<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Collection Form | Aduputty Church</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        /* Navbar Styles */
        .top-nav {
            background-color: rgba(51, 51, 51, 0.9);
            padding: 1rem;
            position: fixed;
            top: 0;  /* Ensures it sticks to the top */
            left: 0;
            width: 100%;
            z-index: 1000;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        body {
            padding-top: 70px; /* Adjust based on navbar height */
        }

        .nav-left {
            display: flex;
            align-items: center;
            gap: 2rem;
        }

        .nav-menu {
            display: flex;
            gap: 2rem;
        }

        .nav-menu a {
            color: white;
            text-decoration: none;
            text-transform: uppercase;
            font-size: 0.9rem;
        }

        .mobile-menu {
            display: none;
            cursor: pointer;
            color: white;
            font-size: 1.5rem;
        }

        /* Background Styling */
        body {
            background: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5)),
                        url('https://images.pexels.com/photos/3978594/pexels-photo-3978594.jpeg?auto=compress&cs=tinysrgb&w=1260&h=750&dpr=1');
            background-size: cover;
            background-position: center;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding-top: 80px;
        }

        /* Form Container */
        .container {
            background: rgba(255, 255, 255, 0.95);
            padding: 2rem;
            border-radius: 8px;
            max-width: 600px;
            width: 100%;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        h2 {
            text-align: center;
            color: #333;
            margin-bottom: 1.5rem;
        }

        .form-group {
            margin-bottom: 1rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            color: #333;
        }

        .form-group input, .form-group select, .form-group textarea {
            width: 100%;
            padding: 0.8rem;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 1rem;
        }

        .checkbox-group {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .form-group textarea {
            resize: vertical;
        }

        .submit-btn {
            width: 100%;
            padding: 0.8rem;
            background-color: #1e2937;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 1rem;
            transition: background 0.3s;
        }

        .submit-btn:hover {
            background-color: #333;
        }

        @media (max-width: 768px) {
            .container {
                width: 90%;
            }
            .nav-menu {
                display: none;
            }
            .mobile-menu {
                display: block;
            }
            .nav-menu.active {
                display: flex;
                flex-direction: column;
                position: absolute;
                top: 100%;
                left: 0;
                right: 0;
                background-color: rgba(51, 51, 51, 0.9);
                padding: 1rem;
            }
        }
    </style>
</head>
<body>

    <!-- Navigation Bar -->
    <nav class="top-nav">
        <div class="nav-left">
            <div class="nav-menu">
                <a href="index.php">Home</a>
                <a href="about.html">About</a>
                <a href="admin.php">Admin</a>
                <a href="login.php">Register</a>
                <a href="contact.html">Contact</a>
            </div>
        </div>
        <div class="nav-right">
            <div class="mobile-menu" onclick="toggleMenu()">☰</div>
        </div>
    </nav>

    <!-- Form Container -->
    <div class="container">
        <h2>Data Collection Form</h2>
        <form action="process.php" method="POST" enctype="multipart/form-data" onsubmit="return validateForm()">

            <div class="form-group">
                <label for="ward_name">Ward Name:</label>
                <select name="ward_name" id="ward_name" required>
                    <option value="">Select Ward</option>
                    <option value="സെൻ്റ് മത്ഥ്യാസ് (തോമാച്ചൻ റോഡ്)">സെൻ്റ് മത്ഥ്യാസ് (തോമാച്ചൻ റോഡ്)</option>
                    <option value="സെൻ്റ് സ്റ്റീഫൻസ് (ചൊവ്വന്നൂർ മെയിൻ റോഡ് )">സെൻ്റ് സ്റ്റീഫൻസ് (ചൊവ്വന്നൂർ മെയിൻ റോഡ് )</option>
                    <option value="സെൻ്റ് ലാസറാസ് (ബ്ലോക്ക് റോഡ് ചൊവ്വന്നൂർ)">സെൻ്റ് ലാസറാസ് (ബ്ലോക്ക് റോഡ് ചൊവ്വന്നൂർ)</option>
                    <option value="സെൻ്റ് ജോൺസ് (പുത്തനങ്ങാടി, ഉദയഗിരി ,സംഘം റോഡ് )">സെൻ്റ് ജോൺസ് (പുത്തനങ്ങാടി, ഉദയഗിരി ,സംഘം റോഡ് )</option>
                    <option value="സെൻ്റ് ഗ്രീഗോറിയോസ് ( പള്ളിക്ക് പിൻവശം ,പള്ളി നട)">സെൻ്റ് ഗ്രീഗോറിയോസ് ( പള്ളിക്ക് പിൻവശം ,പള്ളി നട)</option>
                    <option value="മോർ ഓസിയോ (സീനിയർ ഗ്രൗണ്ട് )">മോർ ഓസിയോ (സീനിയർ ഗ്രൗണ്ട് )</option>
                    <option value="സെൻ്റ് ഡയനഷ്യസ് (മാന്തോപ്പ് )">സെൻ്റ് ഡയനഷ്യസ് (മാന്തോപ്പ് )</option>
                    <option value="മോർ ബസേലിയോസ് (ബ്ലോക്ക് റോഡ് കാണിപ്പയ്യൂർ)">മോർ ബസേലിയോസ് (ബ്ലോക്ക് റോഡ് കാണിപ്പയ്യൂർ)</option>
                    <option value="സെൻ്റ് മേരീസ് (വടുക്കുമുറി )">സെൻ്റ് മേരീസ് (വടുക്കുമുറി )</option>
                    <option value="സെൻ്റ് പോൾസ് (മെയിൻ റോഡ് കാണിപ്പയ്യൂർ)">സെൻ്റ് പോൾസ് (മെയിൻ റോഡ് കാണിപ്പയ്യൂർ)</option>
                    <option value="സെൻ്റ് ഇഗ്നാത്തിയോസ് (പെലക്കാട്ടു പയ്യൂർ, ചൂണ്ടൽ )">സെൻ്റ് ഇഗ്നാത്തിയോസ് (പെലക്കാട്ടു പയ്യൂർ, ചൂണ്ടൽ )</option>
                    <option value="സെൻ്റ് ജോർജ്ജ് (തൃശ്ശൂർ റോഡ്, ഇന്ദിരാനഗർ 1 2 )">സെൻ്റ് ജോർജ്ജ് (തൃശ്ശൂർ റോഡ്, ഇന്ദിരാനഗർ 1 2 )</option>
                    <option value="മോർ അപ്രേം (ചിതറി കിടക്കുന്നവർ)">മോർ അപ്രേം (ചിതറി കിടക്കുന്നവർ)</option>
                </select>
            </div>

            <div class="form-group">
                <label for="head_of_house">Head of Household:</label>
                <input type="text" id="head_of_house" name="head_of_house" required>
            </div>

            <div class="form-group">
                <label for="your_name">Your Name:</label>
                <input type="text" id="your_name" name="your_name" required>
            </div>

            <div class="form-group">
                <label for="relationship">Relationship with Head of House:</label>
                <input type="text" id="relationship" name="relationship" required>
            </div>

            <div class="form-group">
                <label for="address">Address:</label>
                <textarea id="address" name="address" required></textarea>
            </div>

            <div class="form-group">
                <label for="phone">Phone Number:</label>
               <input type="tel" id="phone" name="phone" pattern="\d{10,11}" title="Enter a valid phone number (10-12 digits)" required>

            </div>

            <div class="form-group">
                <label for="dob">Date of Birth:</label>
                <input type="date" id="dob" name="dob" max="" required>
            </div>

            <div class="form-group">
                <label for="baptism_dob">Baptism Date (Optional):</label>
                <input type="date" id="baptism_dob" name="baptism_dob" max="">
            </div>

            <div class="form-group">
                <label for="education">Education:</label>
                <input type="text" id="education" name="education" required>
            </div>

            <div class="form-group">
                <label for="marriage_dob">Marriage Date (If married):</label>
                <input type="date" id="marriage_dob" name="marriage_dob" max="">
            </div>

            <div class="form-group">
                <label for="job">Job (If any):</label>
                <input type="text" id="job" name="job">
            </div>

            <div class="form-group">
                <label for="blood_group">Blood Group:</label>
                <select name="blood_group" id="blood_group" required>
                    <option value="">Select Blood Group</option>
                    <option value="A+">A+</option>
                    <option value="A-">A-</option>
                    <option value="B+">B+</option>
                    <option value="B-">B-</option>
                    <option value="AB+">AB+</option>
                    <option value="AB-">AB-</option>
                    <option value="O+">O+</option>
                    <option value="O-">O-</option>
                </select>
            </div>

            <label for="is_head">If head of the family click checkbox</label>
            <div class="form-group checkbox-group">
                <input type="checkbox" id="is_head" name="is_head" onchange="togglePhoto(this)">
            </div>

            <div class="form-group">
                <label for="photo">Upload Photo (Optional):</label>
                <input type="file" id="photo" name="photo" accept="image/jpeg, image/png, image/jpg" disabled>
            </div>

            <button type="submit" class="submit-btn">Submit</button>
        </form>
    </div>

    <script>
        function togglePhoto(checkbox) {
            document.getElementById('photo').disabled = !checkbox.checked;
        }

        function toggleMenu() {
            document.querySelector('.nav-menu').classList.toggle('active');
        }

        // Prevent future dates for dob, baptism, and marriage date
        const today = new Date().toISOString().split('T')[0];
        document.getElementById("dob").setAttribute("max", today);
        document.getElementById("baptism_dob").setAttribute("max", today);
        document.getElementById("marriage_dob").setAttribute("max", today);

       function validateForm() {
    const phone = document.getElementById('phone').value;
    if (!/^\d{10,12}$/.test(phone)) {
        alert("Please enter a valid phone number (10-12 digits).");
        return false;
    }
    return true;

        }
    </script>
</body>
</html>
