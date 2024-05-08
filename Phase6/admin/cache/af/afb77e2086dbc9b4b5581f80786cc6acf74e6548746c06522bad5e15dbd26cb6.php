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

/* delete_category.twig */
class __TwigTemplate_040ca6b6b37c2012c990cca64d4c2a812219441c57f8221eb8ae6a4998ccd4e3 extends Template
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
    <title>Delete Category</title>
    <link rel=\"stylesheet\" href=\"../style.css\" />
    <link href=\"https://cdn.jsdelivr.net/npm/bootstrap@5.2.0-beta1/dist/css/bootstrap.min.css\" rel=\"stylesheet\" integrity=\"sha384-0evHe/X+R7YkIZDRvuzKMRqM+OrBnVFBL6DOitfPri4tjfHxaWutUpFmBp4vmVor\" crossorigin=\"anonymous\" />
</head>
<body>
<form action=\"/admin/category_delete_action.php\" method=\"post\">
    <div class=\"w-50 py-2\">
        <input type=\"hidden\" name=\"catid\" value=\"";
        // line 13
        echo twig_escape_filter($this->env, twig_get_attribute($this->env, $this->source, ($context["category"] ?? null), "catid", [], "any", false, false, false, 13), "html", null, true);
        echo "\">
        <p>Are you sure you want to delete the category \"";
        // line 14
        echo twig_escape_filter($this->env, twig_get_attribute($this->env, $this->source, ($context["category"] ?? null), "name", [], "any", false, false, false, 14), "html", null, true);
        echo "\"?</p>
        <button type=\"submit\" class=\"btn btn-danger\">Delete</button>
    </div>
</form>
</body>
</html>
";
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName()
    {
        return "delete_category.twig";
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
        return array (  54 => 14,  50 => 13,  37 => 2,);
    }

    public function getSourceContext()
    {
        return new Source("{# delete_category.twig #}
<!DOCTYPE html>
<html lang=\"en\">
<head>
    <meta charset=\"UTF-8\">
    <title>Delete Category</title>
    <link rel=\"stylesheet\" href=\"../style.css\" />
    <link href=\"https://cdn.jsdelivr.net/npm/bootstrap@5.2.0-beta1/dist/css/bootstrap.min.css\" rel=\"stylesheet\" integrity=\"sha384-0evHe/X+R7YkIZDRvuzKMRqM+OrBnVFBL6DOitfPri4tjfHxaWutUpFmBp4vmVor\" crossorigin=\"anonymous\" />
</head>
<body>
<form action=\"/admin/category_delete_action.php\" method=\"post\">
    <div class=\"w-50 py-2\">
        <input type=\"hidden\" name=\"catid\" value=\"{{ category.catid }}\">
        <p>Are you sure you want to delete the category \"{{ category.name }}\"?</p>
        <button type=\"submit\" class=\"btn btn-danger\">Delete</button>
    </div>
</form>
</body>
</html>
", "delete_category.twig", "/var/www/html/admin/templates/delete_category.twig");
    }
}
