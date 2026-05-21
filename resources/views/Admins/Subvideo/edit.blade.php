

<link rel="stylesheet" href="{{asset('https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css')}}" integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous">

<div class="container m-5 p-5">

    <div class="d-flex justify-content-between mb-3">
        <h4 class="">Category/{{$vid->name}}</h4>
        <a href="{{route('subvideo-us')}}" class="btn btn-sm btn-primary">Back</a>
    </div>
<form method="POST" action="{{route('Dashboard.subvideo.update',$vid->id)}}" enctype="multipart/form-data">
    @csrf
    <input type="hidden" name="id" value="{{$vid->id}}">
    <div class="mb-3">
        <label>name</label>
        <input type="text" name="name"  class="form-control" value="{{$vid->name}}">
        <label>video</label>
        <input type="file" name="vid"  class="form-control-file" value="{{$vid->vid}}" class="my-5">
<lable>Gallary</lable>
<select name="gallery_id" required class="form-control">
        @foreach ($gallary as $c)
            <option value="{{ $c->id }}">{{ $c->name }}</option>
        @endforeach
</select>
    </div>
    <button type="submit" class="btn btn-primary">Submit</button>
  </form>
</div>


