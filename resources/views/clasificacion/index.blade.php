{{-- resources/views/clasificacion/index.blade.php --}}
@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h4>Clasificación de Residuos</h4>
                </div>

                <div class="card-body">
                    <form action="{{ route('clasificar.submit') }}" method="POST" enctype="multipart/form-data" id="clasificacionForm">
                        @csrf
                        
                        <div class="mb-3">
                            <label for="imagen" class="form-label">Subir imagen del residuo</label>
                            <input type="file" class="form-control" id="imagen" name="imagen" accept="image/*" required>
                            <div class="form-text">Formatos permitidos: JPEG, PNG, JPG (Max: 2MB)</div>
                        </div>

                        <div class="mb-3">
                            <button type="submit" class="btn btn-primary" id="btnClasificar">
                                <span id="btnText">Clasificar Residuo</span>
                                <div id="spinner" class="spinner-border spinner-border-sm d-none" role="status">
                                    <span class="visually-hidden">Procesando...</span>
                                </div>
                            </button>
                        </div>
                    </form>

                    <div id="preview" class="text-center mb-3 d-none">
                        <img id="previewImage" src="#" alt="Vista previa" class="img-fluid rounded" style="max-height: 300px;">
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('imagen').addEventListener('change', function(e) {
    const preview = document.getElementById('preview');
    const previewImage = document.getElementById('previewImage');
    
    if (this.files && this.files[0]) {
        const reader = new FileReader();
        
        reader.onload = function(e) {
            previewImage.src = e.target.result;
            preview.classList.remove('d-none');
        }
        
        reader.readAsDataURL(this.files[0]);
    }
});

document.getElementById('clasificacionForm').addEventListener('submit', function() {
    const btn = document.getElementById('btnClasificar');
    const btnText = document.getElementById('btnText');
    const spinner = document.getElementById('spinner');
    
    btn.disabled = true;
    btnText.textContent = 'Procesando...';
    spinner.classList.remove('d-none');
});
</script>
@endsection