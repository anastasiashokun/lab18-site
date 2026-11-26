<?php
require_once "shablon_class.php";

// Клас, що формує головну сторінку сайту (3 останні статті)
class FrontPageContent extends Modules {

    private $articles;

    public function __construct($db) {
        parent::__construct($db);
        $this->articles = $this->article->getAllSortDate(); // усі статті, від найновіших до найстаріших
    }

    protected function getTitle() {
        return "Головна сторінка";
    }

    protected function getDescription() {
        return "Тестовий сайт про функції PHP на власному шаблонізаторі";
    }

    protected function getKeyWords() {
        return "php, функції, шаблонізатор";
    }

    protected function getMiddle() {
        // на головній виводимо лише count_blog (3) останніх статей
        $articles = array_slice($this->articles, 0, $this->config->count_blog);
        return "<h2>Останні статті</h2>" . $this->getBlogArticles($articles, 1);
    }
}
?>
