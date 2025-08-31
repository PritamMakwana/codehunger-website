@php  $link = Request::url();
$link_array = explode('/',$link);
$heading = ucwords(str_replace("-"," ",end($link_array)));
@endphp
<div class="title">
    <div class="page-title-area page-title-bg1">
        <div class="d-table">
            <div class="d-table-cell">
                <div class="container">
                    <div class="page-title-content">
                        <h2>{{$heading}}</h2>
                        <ul>
                            <li><a href="/">Home</a></li>
                            <li>{{$heading}}</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <div class="shape-img2"><img src="{{url('assets/image/2.svg')}}" alt="image"></div>
        <div class="shape-img3"><img src="{{url('assets/image/3.svg')}}" alt="image"></div>
        <div class="shape-img4"><img src="{{url('assets/image/4.png')}}" alt="image"></div>
        <div class="shape-img5"><img src="{{url('assets/image/5.png')}}" alt="image"></div>
        <div class="shape-img7"><img src="{{url('assets/image/7.png')}}" alt="image"></div>
        <div class="shape-img8"><img src="{{url('assets/image/8.png')}}" alt="image"></div>
        <div class="shape-img9"><img src="{{url('assets/image/9.png')}}" alt="image"></div>
        <div class="shape-img10"><img src="{{url('assets/image/10.png')}}" alt="image"></div>
    </div>
</div>