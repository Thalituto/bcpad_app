@include('errors.minimal', [
    'code' => '503',
    'title' => 'Service momentanément indisponible',
    'message' => "Le site est momentanément indisponible. Merci de réessayer dans quelques instants.",
    'showRetry' => true,
])
