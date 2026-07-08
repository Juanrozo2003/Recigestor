@extends('layouts.app')

@section('title', 'Términos y Condiciones - Recigestor')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">

            <div class="text-center mb-5">
                <h1 class="display-5 fw-bold text-success">
                    <i class="fas fa-file-contract me-2"></i> Términos y Condiciones
                </h1>
                <p class="text-muted">Última actualización: {{ now()->format('d/m/Y') }}</p>
            </div>

            {{-- Finalidad Educativa y Ambiental --}}
            <div class="card mb-4 shadow-sm">
                <div class="card-body p-4">
                    <h4 class="text-success mb-3">
                        <i class="fas fa-graduation-cap me-2"></i> 1. Finalidad Educativa y Ambiental
                    </h4>
                    <p>
                        <strong>Recigestor</strong> es un sistema académico de gestión de reciclaje y puntos de bienestar
                        universitario, desarrollado como parte de un proyecto educativo de la
                        <strong>Universidad UNAR</strong> — Villavicencio, Colombia.
                    </p>
                    <p>
                        Su propósito es <strong>fomentar la cultura del reciclaje y la separación responsable de residuos
                        sólidos</strong> dentro de la comunidad universitaria, alineado con la normativa ambiental colombiana
                        y el sistema de colores unificado por el <strong>Ministerio de Ambiente y Desarrollo Sostenible</strong>.
                    </p>
                    <div class="alert alert-success mt-3">
                        <i class="fas fa-info-circle me-2"></i>
                        El uso de esta plataforma tiene un carácter <strong>exclusivamente educativo y ambiental</strong>.
                        Los puntos de bienestar otorgados no constituyen un beneficio económico ni tienen valor monetario.
                    </div>
                </div>
            </div>

            {{-- Habeas Data --}}
            <div class="card mb-4 shadow-sm">
                <div class="card-body p-4">
                    <h4 class="text-success mb-3">
                        <i class="fas fa-shield-alt me-2"></i> 2. Protección de Datos Personales (Habeas Data)
                    </h4>
                    <p>
                        En cumplimiento de la <strong>Ley 1581 de 2012</strong> y su Decreto Reglamentario
                        <strong>1377 de 2013</strong>, por los cuales se dictan disposiciones generales para la
                        protección de datos personales en Colombia, informamos lo siguiente:
                    </p>

                    <h5 class="mt-4 mb-2 text-success">2.1 Responsable del Tratamiento</h5>
                    <p>
                        La <strong>Universidad UNAR</strong>, con domicilio en Villavicencio, Meta, Colombia,
                        es responsable del tratamiento de los datos personales recopilados a través de la plataforma
                        Recigestor.
                    </p>

                    <h5 class="mt-4 mb-2 text-success">2.2 Datos Recopilados</h5>
                    <ul>
                        <li><strong>Datos de identificación:</strong> nombre completo, número de documento de identidad.</li>
                        <li><strong>Datos de contacto:</strong> correo electrónico institucional, número de teléfono (opcional).</li>
                        <li><strong>Datos académicos:</strong> programa académico, jornada, semestre.</li>
                        <li><strong>Datos de actividad:</strong> registros de clasificación de residuos, puntos de bienestar acumulados, historial de depósitos.</li>
                    </ul>

                    <h5 class="mt-4 mb-2 text-success">2.3 Finalidad del Tratamiento</h5>
                    <p>Los datos personales serán utilizados exclusivamente para:</p>
                    <ul>
                        <li>Gestionar el registro y autenticación de usuarios en la plataforma.</li>
                        <li>Registrar y dar seguimiento a las actividades de reciclaje y puntos de bienestar.</li>
                        <li>Generar estadísticas agregadas para fines educativos y de mejora ambiental.</li>
                        <li>Cumplir con las obligaciones académicas del proyecto de grado o investigación.</li>
                    </ul>

                    <h5 class="mt-4 mb-2 text-success">2.4 Derechos del Titular</h5>
                    <p>De conformidad con la Ley 1581 de 2012, los titulares de los datos personales tienen derecho a:</p>
                    <ul>
                        <li><strong>Conocer, actualizar y rectificar</strong> sus datos personales tratados por la Universidad UNAR.</li>
                        <li><strong>Solicitar prueba</strong> de la autorización otorgada para el tratamiento.</li>
                        <li><strong>Ser informados</strong> sobre el uso de sus datos personales.</li>
                        <li><strong>Revocar la autorización</strong> y/o solicitar la supresión de sus datos cuando no exista obligación legal que lo impida.</li>
                        <li><strong>Presentar quejas</strong> ante la Superintendencia de Industria y Comercio (SIC) por infracciones a la normativa de protección de datos.</li>
                    </ul>

                    <h5 class="mt-4 mb-2 text-success">2.5 Medidas de Seguridad</h5>
                    <p>
                        La Universidad UNAR adopta las medidas técnicas, humanas y administrativas necesarias para
                        garantizar la seguridad y confidencialidad de los datos personales, evitando su adulteración,
                        pérdida, consulta, uso o acceso no autorizado.
                    </p>

                    <div class="alert alert-info mt-3">
                        <i class="fas fa-envelope me-2"></i>
                        Para ejercer sus derechos como titular de datos, puede contactarnos al correo
                        <strong>inscripciones@aunarvillavicencio.edu.co</strong> o al teléfono <strong>301 5406116</strong>.
                    </div>
                </div>
            </div>

            {{-- Normativa Aplicable --}}
            <div class="card mb-4 shadow-sm">
                <div class="card-body p-4">
                    <h4 class="text-success mb-3">
                        <i class="fas fa-balance-scale me-2"></i> 3. Normativa Aplicable
                    </h4>
                    <p>El uso de esta plataforma se rige por la siguiente normativa colombiana:</p>
                    <ul>
                        <li><strong>Ley 1581 de 2012:</strong> Protección de datos personales.</li>
                        <li><strong>Decreto 1377 de 2013:</strong> Reglamentario de la Ley 1581 de 2012.</li>
                        <li><strong>Ley 1340 de 2009:</strong> Código de colores para la separación de residuos sólidos en la fuente a nivel nacional.</li>
                        <li><strong>Decreto 2380 de 2019:</strong> Reglamentario de gestión integral de residuos sólidos.</li>
                        <li><strong>Ley 99 de 1993:</strong> Creación del Ministerio de Medio Ambiente y normativa ambiental.</li>
                    </ul>
                </div>
            </div>

            {{-- Disposiciones Finales --}}
            <div class="card mb-4 shadow-sm">
                <div class="card-body p-4">
                    <h4 class="text-success mb-3">
                        <i class="fas fa-gavel me-2"></i> 4. Disposiciones Finales
                    </h4>
                    <p>
                        La Universidad UNAR se reserva el derecho de modificar estos términos y condiciones en
                        cualquier momento. Las modificaciones serán publicadas en esta misma página y entrarán en
                        vigor a partir de su publicación.
                    </p>
                    <p>
                        El uso continuado de la plataforma después de dichas modificaciones constituirá la aceptación
                        de los mismos.
                    </p>
                    <p>
                        Para cualquier consulta sobre estos términos, puede comunicarse con nosotros a través de
                        los medios de contacto indicados en esta página.
                    </p>
                </div>
            </div>

            <div class="text-center mt-4 mb-5">
                <a href="{{ route('home') }}" class="btn btn-success btn-lg">
                    <i class="fas fa-home me-2"></i> Volver al Inicio
                </a>
            </div>

        </div>
    </div>
</div>
@endsection
