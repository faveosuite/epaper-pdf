<nav>
    <ul>	
        @if(Auth::check())	
        <li><a href="{{URL::route('home')}}">Home</a></li>
        <li><a href="{{ URL::route('account-sign-out') }}">Sign out</a></li>
        <li><a href="{{ URL::route('account-change-password') }}">Change password</a></li>
        @else
        <li><a href="{{URL::route('account-sign-In')}}">sign in</a></li>
        <li><a href="{{URL::route('account-create')}}">Create account</a></li>
        <li><a href="{{URL::route('account-forgot-password')}}">Forgot password</a></li>

        @endif
    </ul>
</nav>