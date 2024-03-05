<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Tzila</title>
</head>
<body>
<p>
    {{ $details->first_name }} with email: {{ $details->email }}, mobile number: {{ $details->mobile }}<br> sent a contact message about: {{ $details->type }}
</p>
<h3>
    {{ $details->massage }}
</h3>
</body>
</html>