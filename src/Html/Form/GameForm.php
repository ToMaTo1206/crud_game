<?php
declare(strict_types=1);

namespace Html\Form;

use Entity\Collection\CategoryCollection;
use Entity\Collection\DeveloperCollection;
use Entity\Collection\GenreCollection;
use Entity\Developer;
use Entity\Exception\ParameterException;
use Entity\Game;
use Html\StringEscaper;

class GameForm
{

    use StringEscaper;

    private ?Game $game;


    /**
     * @param Game|null $game
     */
    public function __construct(?Game $game = null)
    {
        $this->game = $game;
    }

    public function getGame(): ?Game
    {
        return $this->game;
    }

    public function getHtmlForm(string $action): string
    {
        $id = $this->game?->getId();
        $name = $this->escapeString($this->game?->getName(), ENT_QUOTES, 'UTF-8');
        $releaseYear = $this->game?->getReleaseYear();
        $shortDescription = $this->escapeString($this->game?->getShortDescription(), ENT_QUOTES, 'UTF-8');
        $price = $this->game?->getPrice();
        $windows = $this->game?->getWindows();
        $linux = $this->game?->getLinux();
        $mac = $this->game?->getMac();
        $metacritic = $this->game?->getMetacritic();
        $developerId = $this->game?->getDeveloperId();

        $windowsChecked = '';
        if ($windows) {
            $windowsChecked = 'checked';
        }

        $linuxChecked = '';
        if ($linux) {
            $linuxChecked = 'checked';
        }

        $macChecked = '';
        if ($mac) {
            $macChecked = 'checked';
        }


        $formulaire = <<<HTML
<form action="$action" method="post" class="gameForm">

    <input type="hidden" name="id" value="$id">
    
    <label for="name">Nom</label>
    <input type="text" id="name" name="name" value="$name" placeholder="Nom du Jeu"><p></p>
    
    <label for="releaseYear">Année</label>
    <input type="text" id="releaseYear" name="releaseYear" value="$releaseYear"><p></p>
    
    <label for="shortDescription">Description</label>
    <input type="text" id="shortDescription" name="shortDescription" value="$shortDescription" placeholder="Description"><p></p>
    
    <label for="price">Prix</label>
    <input type="text" id="price" name="price"  value="$price" placeholder="Prix en centimes"><p></p>
    
    <p>Système D'exploitation</p>
    <label>
        <input  name="windows" type="checkbox" value="windows" $windowsChecked>
        Windows
    </label>
   
    
   <label>
        <input  name="linux" type="checkbox" value="linux" $linuxChecked>
        Linux
   </label>
    
    
   <label>
        <input  name="mac" type="checkbox" value="mac" $macChecked>
        Mac
    </label>
    <p></p>
    
    <label for="metacritic">Métacritique</label>
    <input type="text" id="metacritic" name="metacritic"  value="$metacritic" placeholder="/100">  <p></p>
    
    <label for="developerId">Développeur</label>
        <select name="developerId" id="developerId">
HTML;

        $developers = DeveloperCollection::findAll();
        foreach ($developers as $developer) {
            $selected = ($developer->getId() == $developerId) ? 'selected' : '';
            $name = htmlspecialchars($developer->getName(), ENT_QUOTES, 'UTF-8');
            $formulaire .= <<<HTML
        "<option value={$developer->getId()} $selected>$name</option>";
HTML;
        }

        $formulaire .= <<<HTML
            
        </select>
    <p></p>
      
    <button type="submit">Enregistrer</button>
</form>
HTML;
        return $formulaire;

    }



    public function setEntityFromQueryString(): void
    {

        $id = null;
        if (isset($_POST['id']) && is_numeric($_POST['id'])) {
            $id = (int) $_POST['id'];
        }


        if (empty($_POST['name'])) {
            throw new ParameterException("Le nom du jeu est obligatoire");
        }
        $name = $this->escapeString($this->stripTagsAndTrim($_POST['name']));

        $releaseYearRaw = $this->stripTagsAndTrim($_POST['releaseYear']);
        if (!ctype_digit($releaseYearRaw)) {
            throw new ParameterException("L'année doit être un nombre entier.");
        }
        $releaseYear = (int) $releaseYearRaw;

        if (empty($_POST['shortDescription'])) {
            throw new ParameterException("La description du jeu est obligatoire");
        }
        $shortDescription = $this->escapeString($this->stripTagsAndTrim($_POST['shortDescription']));

        $price = null;
        if (isset($_POST['price']) && is_numeric($_POST['price'])) {
            $price = (int) $_POST['price'];
        }

        $windows = ($_POST['windows']);
        if ($windows) {
            $windows = 1;
        } else {
            $windows = 0;
        }


        $linux = ($_POST['linux']);
        if ($linux) {
            $linux = 1;
        } else {
            $linux = 0;
        }

        $mac = ($_POST['mac']);
        if ($mac) {
            $mac = 1;
        } else {
            $mac = 0;
        }


        $metacritic = null;
        if (isset($_POST['metacritic']) && is_numeric($_POST['metacritic'])) {
            $metacritic = (int) $_POST['metacritic'];
        }

        $developerId = null;
        if (isset($_POST['developerId']) && is_numeric($_POST['developerId'])) {
            $developerId = (int) $_POST['developerId'];

        }


        $game = Game::create($id, $name, $releaseYear, $shortDescription, $price * 100, $windows, $linux, $mac, $metacritic, $developerId);

        $this->game = $game;
    }

}