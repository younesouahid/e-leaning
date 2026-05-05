<x-mail::message>
{{-- Logo --}}
<img src="{{ asset('logo-mini.png') }}" alt="LEARNIFY" style="width:150px; margin-bottom:20px;">

# Welcome to LEARNIFY, {{ $user->name }}!

Thank you for registering on **LEARNIFY**. To start exploring, please verify your email:

{{-- Purple button using raw HTML --}}
<a href="{{ $url }}" 
   style="display:inline-block; background-color:#D689FF; color:white; text-decoration:none; padding:12px 24px; border-radius:8px; font-weight:bold;">
Verify My Email
</a>

If you did not create an account, ignore this email.

Thanks,<br>
**The LEARNIFY Team**
</x-mail::message>
