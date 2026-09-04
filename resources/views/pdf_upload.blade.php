<html>
<head>
    <title>Dropzone PDF Upload in Laravel</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/dropzone/4.0.1/min/dropzone.min.css" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/dropzone/4.2.0/min/dropzone.min.js"></script>
</head>
<body>
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <h1 class="text-center">Dropzone PDF Upload in Laravel</h1><br>
                <form action="{{ route('pdf.store') }}" method="post" name="file" files="true" 
                enctype="multipart/form-data" class="dropzone" id="pdf-upload">
                    @csrf
                </form>
                <button type="button" id="button" class="btn btn-primary">Upload</button>
            </div>
        </div>
    </div>
    <script type="text/javascript">
    Dropzone.options.pdfUpload = { // Sesuai dengan ID form 'pdf-upload' (camelCase)
        maxFilesize: 10,
        acceptedFiles: ".pdf", // Hanya menerima ekstensi .pdf
        autoProcessQueue: false,
        init: function() {
            var myDropzone = this;
            $("#button").click(function (e) {
                e.preventDefault();
                myDropzone.processQueue();
            });
        }
    };
</script>
</body>
</html>