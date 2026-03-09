<html>
<head>
<title>Page Title</title>
</head>
<body>

<table>
@foreach($properties as $p)
<tr>
<td>{{ $p->title }}</td>
<td>{{ $p->status }}</td>

<td>
<form method="POST" action="{{ route('property.approve',$p->id) }}">
@csrf
<button>Approve</button>
</form>

<form method="POST" action="{{ route('property.reject',$p->id) }}">
@csrf
<button>Reject</button>
</form>
</td>
</tr>
@endforeach
</table>

</body>
</html>