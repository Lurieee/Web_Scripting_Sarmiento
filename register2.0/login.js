$(document).ready(function(){
    // Password toggle for login
    $('#toggleLoginPassword').on('click', function(){
        const passwordInput = $('#password');
        const type = passwordInput.attr('type') === 'password' ? 'text' : 'password';
        passwordInput.attr('type', type);
        $(this).toggleClass('active');
        $(this).text(type === 'password' ? '🙈' : '👁️');
    });

    $('#loginForm').on('submit', function(e){
        let valid = true;
        $('#loginUsernameError, #loginPasswordError').text('');

        if($('#username').val().trim() === ''){
            $('#loginUsernameError').text('Username required');
            valid = false;
        }
        if($('#password').val().trim() === ''){
            $('#loginPasswordError').text('Password required');
            valid = false;
        }
        if(!valid) e.preventDefault();
    });
});