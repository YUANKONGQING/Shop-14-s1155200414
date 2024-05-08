<?php

use Twig\Environment;
use Twig\Error\LoaderError;
use Twig\Error\RuntimeError;
use Twig\Extension\SandboxExtension;
use Twig\Markup;
use Twig\Sandbox\SecurityError;
use Twig\Sandbox\SecurityNotAllowedTagError;
use Twig\Sandbox\SecurityNotAllowedFilterError;
use Twig\Sandbox\SecurityNotAllowedFunctionError;
use Twig\Source;
use Twig\Template;

/* confirm_delete_category.twig */
class __TwigTemplate_cd256ea8ed12c7134650ed31cf48639307256d5423da2712b23173e99061f0c2 extends Template
{
    private $source;
    private $macros = [];

    public function __construct(Environment $env)
    {
        parent::__construct($env);

        $this->source = $this->getSourceContext();

        $this->parent = false;

        $this->blocks = [
        ];
    }

    protected function doDisplay(array $context, array $blocks = [])
    {
        $macros = $this->macros;
        // line 2
        echo "<!DOCTYPE html>
<html lang=\"en\">
<head>
    <meta charset=\"UTF-8\">
    <title>Confirm Delete Category</title>
    <link href=\"https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css\" rel=\"stylesheet\">
</head>
<body>
<div class=\"container mt-5\">
    <h1 class=\"mt-4 mb-3\">Confirm Delete</h1>
    <a href=\"list_categories.php\" class=\"btn btn-secondary d-flex justify-content-end\">Cancel</a>
    <p>Are you sure you want to delete the category \"";
        // line 13
        echo twig_escape_filter($this->env, ($context["categoryName"] ?? null), "html", null, true);
        echo "\"?</p>
    <form action=\"/admin/category_delete_action.php\" method=\"post\">
        <input type=\"hidden\" name=\"catid\" value=\"";
        // line 15
        echo twig_escape_filter($this->env, ($context["catid"] ?? null), "html", null, true);
        echo "\">
        <button type=\"submit\" class=\"btn btn-danger\">Delete</button>
    </form>
</div>
</body>
</html>
";
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName()
    {
        return "confirm_delete_category.twig";
    }

    /**
     * @codeCoverageIgnore
     */
    public function isTraitable()
    {
        return false;
    }

    /**
     * @codeCoverageIgnore
     */
    public function getDebugInfo()
    {
        return array (  55 => 15,  50 => 13,  37 => 2,);
    }

    public function getSourceContext()
    {
        return new Source("{# confirm_delete_category.twig #}
<!DOCTYPE html>
<html lang=\"en\">
<head>
    <meta charset=\"UTF-8\">
    <title>Confirm Delete Category</title>
    <link href=\"https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css\" rel=\"stylesheet\">
</head>
<body>
<div class=\"container mt-5\">
    <h1 class=\"mt-4 mb-3\">Confirm Delete</h1>
    <a href=\"list_categories.php\" class=\"btn btn-secondary d-flex justify-content-end\">Cancel</a>
    <p>Are you sure you want to delete the category \"{{ categoryName }}\"?</p>
    <form action=\"/admin/category_delete_action.php\" method=\"post\">
        <input type=\"hidden\" name=\"catid\" value=\"{{ catid }}\">
        <button type=\"submit\" class=\"btn btn-danger\">Delete</button>
    </form>
</div>
</body>
</html>
", "confirm_delete_category.twig", "/var/www/html/admin/templates/confirm_delete_category.twig");
    }
}
