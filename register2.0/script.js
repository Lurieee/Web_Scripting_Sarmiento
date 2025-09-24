$(document).ready(function(){
    // --- Username AJAX Check ---
    $('#username').on('input', function(){
        let username = $(this).val().trim();
        $('#usernameStatus').text('');
        if(username.length >= 3){
            $.ajax({
                url: 'check_username.php',
                type: 'POST',
                data: { username: username },
                success: function(response){
                    if(response == 'taken'){
                        $('#usernameStatus').text('Username already taken').css('color', 'red');
                    } else {
                        $('#usernameStatus').text('Username available').css('color', 'green');
                    }
                }
            });
        }
    });

    // --- Email Validation ---
    $('#email').on('input', function(){
        let email = $(this).val().trim();
        const regex = /^\S+@\S+\.\S+$/;
        if(regex.test(email)){
            $('#emailStatus').text('Valid Email').css('color', 'green');
        } else {
            $('#emailStatus').text('Invalid Email').css('color', 'red');
        }
    });

    // --- Password Strength ---
    $('#password').on('input', function(){
        let pass = $(this).val();
        let strength = "Weak";
        let color = "red";

        if(pass.length >= 8 && /[A-Z]/.test(pass) && /[a-z]/.test(pass) && /\d/.test(pass) && /[\W]/.test(pass)){
            strength = "Strong";
            color = "green";
        } else if(pass.length >= 6){
            strength = "Medium";
            color = "orange";
        }

        $('#passwordStrength').text('Strength: ' + strength).css('color', color);
    });

    // --- Password Toggle Visibility ---
function setupPasswordToggle(passwordId, toggleId) {
    const passwordInput = $(passwordId);
    const toggleButton = $(toggleId);
    
    toggleButton.on('click', function() {
        const type = passwordInput.attr('type') === 'password' ? 'text' : 'password';
        passwordInput.attr('type', type);
        toggleButton.toggleClass('active');
        toggleButton.text(type === 'password' ? '🙈' : '👁️');
    });
}

// Initialize password toggles
$(document).ready(function(){
    setupPasswordToggle('#password', '#togglePassword');
    setupPasswordToggle('#confirmPassword', '#toggleConfirmPassword');
    
    
    // --- Username AJAX Check ---
    $('#username').on('input', function(){
  
    });


});

    // --- Form Submission Validation ---
    $('#registrationForm').on('submit', function(e){
        let valid = true;
        $('.error').text('');

        const fullname = $('#fullname').val().trim();
        const email = $('#email').val().trim();
        const username = $('#username').val().trim();
        const password = $('#password').val().trim();
        const confirmPassword = $('#confirmPassword').val().trim();

        if(fullname === '') { $('#nameError').text('Full name required'); valid = false; }
        const emailRegex = /^\S+@\S+\.\S+$/;
        if(email === '' || !emailRegex.test(email)) { $('#emailError').text('Valid email required'); valid = false; }
        if(username === '') { $('#usernameError').text('Username required'); valid = false; }
        if($('#usernameStatus').text() === 'Username already taken'){ valid = false; }
        if(password === '') { $('#passwordError').text('Password required'); valid = false; }
        if(confirmPassword !== password) { $('#confirmPasswordError').text('Passwords do not match'); valid = false; }

        if(!valid) e.preventDefault();
    });
});
