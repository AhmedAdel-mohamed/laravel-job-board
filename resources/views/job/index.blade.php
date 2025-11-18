<div>
<h1>hello</h1>
<h3>my name is : {{$name}}</h3>

@foreach ($jobs as $job)
    <div>
        <h2>{{ $job['title'] }} : {{ $job ['salary'] }} : {{ $job ['email'] }}</h2>
    </div>  

@endforeach
</div>
