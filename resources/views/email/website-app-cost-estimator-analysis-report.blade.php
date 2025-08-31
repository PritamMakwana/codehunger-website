<!DOCTYPE html>
<html>

<head>
    <title>{{ $title }} - Analysis Report</title>
</head>

<body>
    <h2>Your {{ $title }} AI Analysis Report</h2>
    <h3>Your Idea:</h3>
    <p>{{ $idea }}</p>

    <h3>Analysis:</h3>
    <div>{!! $analysis !!}</div>

    <p>Thank you for using {{ $title }} AI!</p>
</body>

</html>
