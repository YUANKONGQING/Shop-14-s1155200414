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

/* confirm_delete_product.twig */
class __TwigTemplate_f753fc93b2b8afa6f980125653e89c392b17244061b1fdb1964cf377762d062f extends Template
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
    <title>Confirm Delete Product</title>
    <link href=\"https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css\" rel=\"stylesheet\">
</head>
<body>
<div class=\"container mt-5\">
    <h1 class=\"mt-4 mb-3\">Confirm Delete</h1>
    <a href=\"list_products.php\" class=\"btn btn-secondary d-flex justify-content-end\">Cancel</a>
    <p>Are you sure you want to delete the product \"";
        // line 13
        echo twig_escape_filter($this->env, ($context["productName"] ?? null), "html", null, true);
        echo "\"?</p>
    <form action=\"/admin/product_delete_action.php\" method=\"post\">
        <input type=\"hidden\" name=\"pid\" value=\"";
        // line 15
        echo twig_escape_filter($this->env, ($context["pid"] ?? null), "html", null, true);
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
        return "confirm_delete_product.twig";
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
        return new Source("{# confirm_delete_product.twig #}
<!DOCTYPE html>
<html lang=\"en\">
<head>
    <meta charset=\"UTF-8\">
    <title>Confirm Delete Product</title>
    <link href=\"https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css\" rel=\"stylesheet\">
</head>
<body>
<div class=\"container mt-5\">
    <h1 class=\"mt-4 mb-3\">Confirm Delete</h1>
    <a href=\"list_products.php\" class=\"btn btn-secondary d-flex justify-content-end\">Cancel</a>
    <p>Are you sure you want to delete the product \"{{ productName }}\"?</p>
    <form action=\"/admin/product_delete_action.php\" method=\"post\">
        <input type=\"hidden\" name=\"pid\" value=\"{{ pid }}\">
        <button type=\"submit\" class=\"btn btn-danger\">Delete</button>
    </form>
</div>
</body>
</html>
", "confirm_delete_product.twig", "/var/www/html/admin/templates/confirm_delete_product.twig");
    }
}
