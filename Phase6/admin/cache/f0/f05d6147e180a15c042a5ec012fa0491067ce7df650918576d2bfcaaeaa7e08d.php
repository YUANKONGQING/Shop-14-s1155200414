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

/* delete_product.twig */
class __TwigTemplate_0f750e9adce4f4f5542d88e0f6d50eab52dac20c2949496d664ed6b44a5cbd6e extends Template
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
    <title>Delete Product</title>
    <link rel=\"stylesheet\" href=\"../style.css\" />
    <link href=\"https://cdn.jsdelivr.net/npm/bootstrap@5.2.0-beta1/dist/css/bootstrap.min.css\" rel=\"stylesheet\" integrity=\"sha384-0evHe/X+R7YkIZDRvuzKMRqM+OrBnVFBL6DOitfPri4tjfHxaWutUpFmBp4vmVor\" crossorigin=\"anonymous\" />
</head>
<body>
<form action=\"/admin/product_delete_action.php\" method=\"post\">
    <div class=\"w-50 py-2\">
        <input type=\"hidden\" name=\"pid\" value=\"";
        // line 13
        echo twig_escape_filter($this->env, twig_get_attribute($this->env, $this->source, ($context["product"] ?? null), "pid", [], "any", false, false, false, 13), "html", null, true);
        echo "\">
        <p>Are you sure you want to delete the product \"";
        // line 14
        echo twig_escape_filter($this->env, twig_get_attribute($this->env, $this->source, ($context["product"] ?? null), "name", [], "any", false, false, false, 14), "html", null, true);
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
        return "delete_product.twig";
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
        return new Source("{# delete_product.twig #}
<!DOCTYPE html>
<html lang=\"en\">
<head>
    <meta charset=\"UTF-8\">
    <title>Delete Product</title>
    <link rel=\"stylesheet\" href=\"../style.css\" />
    <link href=\"https://cdn.jsdelivr.net/npm/bootstrap@5.2.0-beta1/dist/css/bootstrap.min.css\" rel=\"stylesheet\" integrity=\"sha384-0evHe/X+R7YkIZDRvuzKMRqM+OrBnVFBL6DOitfPri4tjfHxaWutUpFmBp4vmVor\" crossorigin=\"anonymous\" />
</head>
<body>
<form action=\"/admin/product_delete_action.php\" method=\"post\">
    <div class=\"w-50 py-2\">
        <input type=\"hidden\" name=\"pid\" value=\"{{ product.pid }}\">
        <p>Are you sure you want to delete the product \"{{ product.name }}\"?</p>
        <button type=\"submit\" class=\"btn btn-danger\">Delete</button>
    </div>
</form>
</body>
</html>
", "delete_product.twig", "/var/www/html/admin/templates/delete_product.twig");
    }
}
