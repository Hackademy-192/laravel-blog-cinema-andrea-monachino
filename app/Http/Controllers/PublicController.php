<?php

namespace App\Http\Controllers;

class PublicController extends Controller
{
    // attributi dei film (array)
    public $all_films = [
        [
            'id' => 1,
            'title' => 'Interstellar',
            'year' => 2014,
            'category' => 'Fantascienza',
            'review' => "Un viaggio oltre i confini dello spazio che in realtà parla di casa, di tempo perduto e del legame tra un padre e una figlia. Christopher Nolan mescola fisica teorica ed emozione pura, mentre la colonna sonora di Hans Zimmer trasforma ogni sequenza in un'esperienza quasi religiosa. Da vedere sullo schermo più grande possibile.",
        ],
        [
            'id' => 2,
            'title' => 'Parasite',
            'year' => 2019,
            'category' => 'Thriller',
            'review' => 'Una commedia nera che scivola lentamente nel thriller, fino a esplodere in un finale impossibile da dimenticare. Bong Joon-ho racconta la distanza tra due famiglie usando la casa come un campo di battaglia, con una regia precisa al millimetro. Fa ridere, inquieta e lascia parecchio su cui riflettere.',
        ],
        [
            'id' => 3,
            'title' => 'La vita è bella',
            'year' => 1997,
            'category' => 'Drammatico',
            'review' => "Roberto Benigni riesce nell'impresa di raccontare l'orrore con gli occhi di un bambino, proteggendolo con l'arma più fragile e potente di tutte: la fantasia. La prima parte è una favola romantica piena di gag, la seconda è un pugno nello stomaco che non perde mai la tenerezza. Un film che si porta nel cuore.",
        ],
    ];

    // homepage
    public function homepage()
    {
        return view('welcome');
    }

    // i miei film preferiti
    public function film_index()
    {
        return view('movies', [
            'movies' => $this->all_films,
        ]);
    }

    // card dei film
    public function card_show($id)
    {
        foreach ($this->all_films as $single_film) {
            if ($single_film['id'] == $id) {
                return view('detail', [
                    'movie' => $single_film,
                ]);
            }
        }

        abort(404);
    }

    // about me
    public function talk_about_me()
    {
        return view('about_me');
    }
}
