<?php
function renderCategoryCard($category, $isActive = false) {
    $activeClass = $isActive ? 'active' : '';
    $id = htmlspecialchars($category['id']);
    $name = htmlspecialchars($category['name']);
    $icon = htmlspecialchars($category['icon']);
    echo <<<HTML
    <button class="category-card {$activeClass}" data-category="{$id}" type="button">
      <span class="category-icon">
        <i data-lucide="{$icon}" width="22" height="22"></i>
      </span>
      <span class="category-name">{$name}</span>
    </button>
    HTML;
}