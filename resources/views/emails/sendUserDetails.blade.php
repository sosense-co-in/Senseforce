@component('mail::message')


Dear **{{$user->first_name}} {{$user->last_name}}**,

Your account has been created successfully on **Sensefox** portal.

Please Note the userId and password for all further communication with us.

login to the system using following credentials.


##UserId : {{$user->email}}
##Password : password



You can change your password once you login.

In case you have any query, You can connect with us at help@powervision.co.in


@component('mail::button', ['url' => config('app.url')])
Click Here To Login
@endcomponent

Thanks & Regards,<br>
{{ config('app.name') }}
@endcomponent
