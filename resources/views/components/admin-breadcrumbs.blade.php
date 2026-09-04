@props(['title' => 'Dashboard', 'parent' => null, 'parentRoute' => null])

<div class="row">
    <div class="col-12">
        <div class="page-title-box justify-content-start">
            <ol class="breadcrumb mb-0 ms-0">
                <li class="breadcrumb-item">
                    <a href="{{ route('admin.dashboard') }}" aria-label="Home">
                        <i class="ri-home-4-line"></i>
                    </a>
                </li>
                @if($parent && $parentRoute)
                    <li class="breadcrumb-item"><a href="{{ $parentRoute }}">{{ $parent }}</a></li>
                @endif
                <li class="breadcrumb-item active">{{ $title }}</li>
            </ol>
        </div>
    </div>
</div>
