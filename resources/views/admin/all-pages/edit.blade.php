@extends('admin.layouts.main')
@section('content')
<div class="main">
    <div class="card">
        <div class="card-header">
            <h4 class="card-title mb-0 fs-4">Edit page</h4>
        </div>
        <div class="card-body card_form">
            <form method="POST" action="{{route('update.page.content')}}">
                @csrf
                <input type="hidden" name="id" name="id" value="{{ $page->id }}">

                <div class="row mx-0">
                    <div class="col-md-6 mb-3">
                        <div class="form-group">
                            <label for="" class="form-label">Page Title</label>
                            <input id="" type="text" class="form-control " name="title" value="{{$page->title}}" required="">
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="form-group">
                            <label for="" class="form-label">Page Type</label>
                            <select name="type" class="form-control" required="" value="{{$page->type}}">
                                <option value=""> Select type </option>
                                <option value="privacy_policy" @if($page->type == 'privacy_policy') selected @endif> Privacy policy</option>
                                <option value="terms_of_service" @if($page->type == 'terms_of_service') selected @endif> Terms of service </option>
                                <option value="about_us" @if($page->type == 'about_us') selected @endif> About us </option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-12 mb-3">
                        <div class="form-group">
                            <label for="" class="form-label">Page Content</label>
                            <textarea id="description" name="description" class=""> {{$page->description}} </textarea>
                        </div>
                    </div>
                    <div class="text-end col-12">
                        <button type="submit" id="saveAppearance" class="btn btn-primary">Update</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
@section('styles')
    <script src="https://cdn.tiny.cloud/1/hfnfobr2bopj390p6df2rqhhvd7hkxh4aff3kdmbyih2z5pb/tinymce/8/tinymce.min.js" referrerpolicy="origin" crossorigin="anonymous"></script>
@endsection
@section('scripts')
<script>
    tinymce.init({
        selector: '#description',
        skin: 'oxide-dark',
        content_css: 'dark',
        plugins: [
        'anchor', 'autolink', 'charmap', 'codesample', 'emoticons', 'link', 'lists', 'media', 'searchreplace', 'table', 'visualblocks', 'wordcount',
        'checklist', 'mediaembed', 'casechange', 'formatpainter', 'pageembed', 'a11ychecker', 'tinymcespellchecker', 'permanentpen', 'powerpaste', 'advtable', 'advcode', 'advtemplate', 'ai', 'uploadcare', 'mentions', 'tinycomments', 'tableofcontents', 'footnotes', 'mergetags', 'autocorrect', 'typography', 'inlinecss', 'markdown','importword', 'exportword', 'exportpdf'
        ],
        toolbar: 'undo redo | blocks fontfamily fontsize | bold italic underline strikethrough | link media table mergetags | addcomment showcomments | spellcheckdialog a11ycheck typography uploadcare | align lineheight | checklist numlist bullist indent outdent | emoticons charmap | removeformat',
        tinycomments_mode: 'embedded',
        ai_request: (request, respondWith) => respondWith.string(() => Promise.reject('See docs to implement AI Assistant')),
        uploadcare_public_key: '0ffd4cf0ed19a66caa14',
    });
</script>
@endsection