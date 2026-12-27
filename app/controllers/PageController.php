<?php

class PageController
{
    public function privacidade(): void
    {
        $title = 'Privacidade e cookies';
        require BASE_PATH . '/app/views/privacidade.php';
    }
}
