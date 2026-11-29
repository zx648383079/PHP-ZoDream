<?php
declare(strict_types=1);
namespace Module\Book\Domain;

use Module\Auth\Domain\Model\UserMetaModel;
use Zodream\Infrastructure\Concerns\Attributes;

class Setting {

    use Attributes;

    const KEY = 'book_settings';

    protected bool $isNew = true;

    protected bool $isChange = false;

    protected $__attributes = [];


    public function load() {
        if (!auth()->guest()) {
            $this->__attributes = UserMetaModel::getArr(self::KEY);
        }
        if (empty($this->__attributes)) {
            $this->initialize();
        } else {
            $this->isNew = false;
        }
        foreach ($this->__attributes as $key => $item) {
            $this->__attributes[$key] = request()->cookie($key, $item);
            if ($this->__attributes[$key] != $item) {
                $this->isChange = true;
            }
        }
        return $this;
    }

    public function initialize() {
        if (empty($this->__attributes)) {
            $this->__attributes = [
                'theme' => 0,
                'font' => 3,
                'size' => 18,
                'width' => 800
            ];
        }
    }

    public function apply() {
        foreach ($this->__attributes as $key => $item) {
            if ($item == request()->cookie($key)) {
                continue;
            }
            response()->cookie($key, $item);
        }
        return $this;
    }

    public function save() {
        $this->apply();
        if (auth()->guest()) {
            return false;
        }
        if ($this->isNew) {
            $this->isChange = false;
            return UserMetaModel::insertArr(self::KEY, $this->__attributes);
        }
        if (!$this->isChange) {
            return false;
        }
        $this->isChange = false;
        return UserMetaModel::updateArr(self::KEY, $this->__attributes);
    }

    public function setAttribute(mixed $key, mixed $value = null) {
        if (!is_array($key)
            && isset($this->__attributes[$key])
            && $this->__attributes[$key] == $value) {
            return $this;
        }
        $this->isChange = true;
        if (is_object($key)) {
            $key = (array)$key;
        }
        if (is_array($key)) {
            $this->__attributes = array_merge($this->__attributes, $key);
            return $this;
        }
        if (empty($key)) {
            return $this;
        }
        $this->__attributes[$key] = $value;
        return $this;
    }
}