@include('errors.minimal', [
    'code' => '500',
    'title' => 'Une erreur est survenue',
    'message' => "Le site rencontre un problème technique passager. Merci de réessayer dans quelques instants.",
    'showRetry' => true,
])
