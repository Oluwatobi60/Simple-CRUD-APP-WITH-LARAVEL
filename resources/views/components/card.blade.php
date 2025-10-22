@props(['highlight' => false])


<div @class(['highlight' => $highlight, 'card'])>
    <div class="card-body">
        {{ $slot }}
        <a {{ $attributes }} class="btn btn-primary text-white">View Details</a>
    </div>  
</div>