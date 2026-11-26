<?php
require_once "shablon_class.php";

// Клас, що виводить користувацькі повідомлення (наприклад, про успішну реєстрацію)
class MessageContent extends Modules {

    private $name;

    public function __construct($db) {
        parent::__construct($db);
        $this->name = isset($_SESSION["page_message"]) ? $_SESSION["page_message"] : "";
        unset($_SESSION["page_message"]);
        if ($this->name == "") $this->redirect($this->config->address);
    }

    protected function getTitle() {
        return $this->message->getTitle($this->name);
    }

    protected function getDescription() {
        return $this->message->getTitle($this->name);
    }

    protected function getKeyWords() {
        return "повідомлення";
    }

    protected function getMiddle() {
        $sr["title"] = $this->message->getTitle($this->name);
        $sr["text"] = $this->message->getText($this->name);
        return $this->getReplaceTemplate($sr, "message");
    }
}
?>
