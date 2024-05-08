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

/* mainPage.twig */
class __TwigTemplate_8ca285ee22119a0b9a6fc3d5c3f8e5a089d9dacb852b6d99280754f5e5690503 extends Template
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
        // line 1
        echo "<!DOCTYPE html>
<html lang=\"en\">

<head>
    <meta charset=\"UTF-8\" />
    <title>Dummy Travel Agency</title>
    <link href=\"https://cdn.jsdelivr.net/npm/bootstrap@5.2.0-beta1/dist/css/bootstrap.min.css\" rel=\"stylesheet\" integrity=\"sha384-0evHe/X+R7YkIZDRvuzKMRqM+OrBnVFBL6DOitfPri4tjfHxaWutUpFmBp4vmVor\" crossorigin=\"anonymous\" />
    <link rel=\"stylesheet\" href=\"style.css\" />
</head>

<body>
<header>
    <nav class=\"navbar navbar-expand-lg navbar-light bg-light\">
        <div class=\"container-fluid\">
            <a class=\"navbar-brand\" href=\"index.php\">Dummy Travel Agency</a>
            <button class=\"navbar-toggler\" type=\"button\" data-bs-toggle=\"collapse\" data-bs-target=\"#navbarSupportedContent\" aria-controls=\"navbarSupportedContent\" aria-expanded=\"false\" aria-label=\"Toggle navigation\">
                <span class=\"navbar-toggler-icon\"></span>
            </button>
            <div class=\"collapse navbar-collapse\" id=\"navbarSupportedContent\">
                <ul class=\"navbar-nav me-auto mb-2 mb-lg-0\">
                    <li class=\"nav-item\">
                        <a class=\"nav-link active\" aria-current=\"page\" href=\"index.php\">Home</a>
                    </li>
                    <li class=\"nav-item dropdown\">
                        <a class=\"nav-link dropdown-toggle\" href=\"#\" id=\"navbarDropdown\" role=\"button\" data-bs-toggle=\"dropdown\" aria-expanded=\"false\">
                            Categories
                        </a>
                        <ul class=\"dropdown-menu\" aria-labelledby=\"navbarDropdown\">
                            ";
        // line 29
        $context['_parent'] = $context;
        $context['_seq'] = twig_ensure_traversable(($context["categories"] ?? null));
        foreach ($context['_seq'] as $context["_key"] => $context["category"]) {
            // line 30
            echo "                                <li><a class=\"dropdown-item\" href=\"#\" data-category=\"";
            echo twig_escape_filter($this->env, twig_lower_filter($this->env, twig_get_attribute($this->env, $this->source, $context["category"], "name", [], "any", false, false, false, 30)), "html", null, true);
            echo "\">";
            echo twig_escape_filter($this->env, twig_get_attribute($this->env, $this->source, $context["category"], "name", [], "any", false, false, false, 30), "html", null, true);
            echo "</a></li>
                            ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_iterated'], $context['_key'], $context['category'], $context['_parent'], $context['loop']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 32
        echo "                        </ul>
                    </li>
                </ul>
                <form class=\"d-flex\">
                    <input class=\"form-control me-2\" type=\"search\" placeholder=\"Search\" aria-label=\"Search\" />
                    <button class=\"btn btn-outline-success\" type=\"submit\">Search</button>
                </form>
            </div>
        </div>
    </nav>
</header>

<main>
    <div class=\"container\">
        <section>
            <div class=\"row\">
                ";
        // line 48
        $context['_parent'] = $context;
        $context['_seq'] = twig_ensure_traversable(($context["products"] ?? null));
        foreach ($context['_seq'] as $context["_key"] => $context["product"]) {
            // line 49
            echo "                    <div class=\"col-md-4\">
                        <div class=\"card mb-4\" data-category=\"";
            // line 50
            echo twig_escape_filter($this->env, twig_get_attribute($this->env, $this->source, $context["product"], "category_name", [], "any", false, false, false, 50), "html", null, true);
            echo "\">
                            <a href=\"products/";
            // line 51
            echo twig_escape_filter($this->env, twig_replace_filter(twig_lower_filter($this->env, twig_get_attribute($this->env, $this->source, $context["product"], "name", [], "any", false, false, false, 51)), [" " => "_"]), "html", null, true);
            echo ".html\">
                                <img src=\"images/";
            // line 52
            echo twig_escape_filter($this->env, twig_get_attribute($this->env, $this->source, $context["product"], "image", [], "any", false, false, false, 52), "html", null, true);
            echo "\" class=\"card-img-top\" alt=\"";
            echo twig_escape_filter($this->env, twig_get_attribute($this->env, $this->source, $context["product"], "name", [], "any", false, false, false, 52), "html", null, true);
            echo "\">
                            </a>
                            <div class=\"card-body\">
                                <h5 class=\"card-title\">";
            // line 55
            echo twig_escape_filter($this->env, twig_get_attribute($this->env, $this->source, $context["product"], "name", [], "any", false, false, false, 55), "html", null, true);
            echo "</h5>
                                <p class=\"card-text\">";
            // line 56
            echo twig_escape_filter($this->env, twig_get_attribute($this->env, $this->source, $context["product"], "short_description", [], "any", false, false, false, 56), "html", null, true);
            echo "</p>
                                <div class=\"d-flex justify-content-between align-items-center\">
                                    <div class=\"btn-group\">
                                        <button type=\"button\" class=\"btn btn-sm btn-outline-secondary\" onclick=\"location.href='products/";
            // line 59
            echo twig_escape_filter($this->env, twig_replace_filter(twig_lower_filter($this->env, twig_get_attribute($this->env, $this->source, $context["product"], "name", [], "any", false, false, false, 59)), [" " => "_"]), "html", null, true);
            echo ".html'\">View Details</button>
                                        <button type=\"button\" class=\"btn btn-sm btn-primary\" data-price=\"";
            // line 60
            echo twig_escape_filter($this->env, twig_get_attribute($this->env, $this->source, $context["product"], "price", [], "any", false, false, false, 60), "html", null, true);
            echo "\">Add to Cart</button>
                                    </div>
                                    <span class=\"text-muted\">\$";
            // line 62
            echo twig_escape_filter($this->env, twig_get_attribute($this->env, $this->source, $context["product"], "price", [], "any", false, false, false, 62), "html", null, true);
            echo "</span>
                                </div>
                            </div>
                        </div>
                    </div>
                ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_iterated'], $context['_key'], $context['product'], $context['_parent'], $context['loop']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 68
        echo "            </div>
        </section>
    </div>
</main>

<footer>
    <div class=\"container\">
        <div class=\"row\">
            <div class=\"col-md-4\">
                <h5>Information</h5>
                <ul class=\"list-unstyled\">
                    <li><a href=\"#\">About Us</a></li>
                    <li><a href=\"#\">Contact Us</a></li>
                    <li><a href=\"#\">Terms and Conditions</a></li>
                    <li><a href=\"#\">Privacy Policy</a></li>
                </ul>
            </div>
            <div class=\"col-md-4\">
                <h5>Customer Service</h5>
                <ul class=\"list-unstyled\">
                    <li><a href=\"#\">Help Center</a></li>
                    <li><a href=\"#\">Returns and Refunds</a></li>
                    <li><a href=\"#\">Shipping and Delivery</a></li>
                    <li><a href=\"#\">FAQs</a></li>
                </ul>
            </div>
            <div class=\"col-md-4\">
                <h5>Social Media</h5>
                <ul class=\"list-unstyled\">
                    <li><a href=\"#\">Facebook</a></li>
                    <li><a href=\"#\">Twitter</a></li>
                    <li><a href=\"#\">Instagram</a></li>
                    <li><a href=\"#\">Pinterest</a></li>
                </ul>
            </div>
        </div>
    </div>
</footer>

<script src=\"main.js\"></script>
<script src=\"https://cdn.jsdelivr.net/npm/bootstrap@5.2.0-beta1/dist/js/bootstrap.bundle.min.js\" integrity=\"sha384-pprn3073KE6tl6bjs2QrFaJGz5/SUsLqktiwsUTF55Jfv3qYSDhgCecCxMW52nD2\" crossorigin=\"anonymous\"></script>
</body>

</html>
";
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName()
    {
        return "mainPage.twig";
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
        return array (  154 => 68,  142 => 62,  137 => 60,  133 => 59,  127 => 56,  123 => 55,  115 => 52,  111 => 51,  107 => 50,  104 => 49,  100 => 48,  82 => 32,  71 => 30,  67 => 29,  37 => 1,);
    }

    public function getSourceContext()
    {
        return new Source("<!DOCTYPE html>
<html lang=\"en\">

<head>
    <meta charset=\"UTF-8\" />
    <title>Dummy Travel Agency</title>
    <link href=\"https://cdn.jsdelivr.net/npm/bootstrap@5.2.0-beta1/dist/css/bootstrap.min.css\" rel=\"stylesheet\" integrity=\"sha384-0evHe/X+R7YkIZDRvuzKMRqM+OrBnVFBL6DOitfPri4tjfHxaWutUpFmBp4vmVor\" crossorigin=\"anonymous\" />
    <link rel=\"stylesheet\" href=\"style.css\" />
</head>

<body>
<header>
    <nav class=\"navbar navbar-expand-lg navbar-light bg-light\">
        <div class=\"container-fluid\">
            <a class=\"navbar-brand\" href=\"index.php\">Dummy Travel Agency</a>
            <button class=\"navbar-toggler\" type=\"button\" data-bs-toggle=\"collapse\" data-bs-target=\"#navbarSupportedContent\" aria-controls=\"navbarSupportedContent\" aria-expanded=\"false\" aria-label=\"Toggle navigation\">
                <span class=\"navbar-toggler-icon\"></span>
            </button>
            <div class=\"collapse navbar-collapse\" id=\"navbarSupportedContent\">
                <ul class=\"navbar-nav me-auto mb-2 mb-lg-0\">
                    <li class=\"nav-item\">
                        <a class=\"nav-link active\" aria-current=\"page\" href=\"index.php\">Home</a>
                    </li>
                    <li class=\"nav-item dropdown\">
                        <a class=\"nav-link dropdown-toggle\" href=\"#\" id=\"navbarDropdown\" role=\"button\" data-bs-toggle=\"dropdown\" aria-expanded=\"false\">
                            Categories
                        </a>
                        <ul class=\"dropdown-menu\" aria-labelledby=\"navbarDropdown\">
                            {% for category in categories %}
                                <li><a class=\"dropdown-item\" href=\"#\" data-category=\"{{ category.name | lower }}\">{{ category.name }}</a></li>
                            {% endfor %}
                        </ul>
                    </li>
                </ul>
                <form class=\"d-flex\">
                    <input class=\"form-control me-2\" type=\"search\" placeholder=\"Search\" aria-label=\"Search\" />
                    <button class=\"btn btn-outline-success\" type=\"submit\">Search</button>
                </form>
            </div>
        </div>
    </nav>
</header>

<main>
    <div class=\"container\">
        <section>
            <div class=\"row\">
                {% for product in products %}
                    <div class=\"col-md-4\">
                        <div class=\"card mb-4\" data-category=\"{{ product.category_name }}\">
                            <a href=\"products/{{ product.name | lower | replace({' ': '_'}) }}.html\">
                                <img src=\"images/{{ product.image }}\" class=\"card-img-top\" alt=\"{{ product.name }}\">
                            </a>
                            <div class=\"card-body\">
                                <h5 class=\"card-title\">{{ product.name }}</h5>
                                <p class=\"card-text\">{{ product.short_description }}</p>
                                <div class=\"d-flex justify-content-between align-items-center\">
                                    <div class=\"btn-group\">
                                        <button type=\"button\" class=\"btn btn-sm btn-outline-secondary\" onclick=\"location.href='products/{{ product.name | lower | replace({' ': '_'}) }}.html'\">View Details</button>
                                        <button type=\"button\" class=\"btn btn-sm btn-primary\" data-price=\"{{ product.price }}\">Add to Cart</button>
                                    </div>
                                    <span class=\"text-muted\">\${{ product.price }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                {% endfor %}
            </div>
        </section>
    </div>
</main>

<footer>
    <div class=\"container\">
        <div class=\"row\">
            <div class=\"col-md-4\">
                <h5>Information</h5>
                <ul class=\"list-unstyled\">
                    <li><a href=\"#\">About Us</a></li>
                    <li><a href=\"#\">Contact Us</a></li>
                    <li><a href=\"#\">Terms and Conditions</a></li>
                    <li><a href=\"#\">Privacy Policy</a></li>
                </ul>
            </div>
            <div class=\"col-md-4\">
                <h5>Customer Service</h5>
                <ul class=\"list-unstyled\">
                    <li><a href=\"#\">Help Center</a></li>
                    <li><a href=\"#\">Returns and Refunds</a></li>
                    <li><a href=\"#\">Shipping and Delivery</a></li>
                    <li><a href=\"#\">FAQs</a></li>
                </ul>
            </div>
            <div class=\"col-md-4\">
                <h5>Social Media</h5>
                <ul class=\"list-unstyled\">
                    <li><a href=\"#\">Facebook</a></li>
                    <li><a href=\"#\">Twitter</a></li>
                    <li><a href=\"#\">Instagram</a></li>
                    <li><a href=\"#\">Pinterest</a></li>
                </ul>
            </div>
        </div>
    </div>
</footer>

<script src=\"main.js\"></script>
<script src=\"https://cdn.jsdelivr.net/npm/bootstrap@5.2.0-beta1/dist/js/bootstrap.bundle.min.js\" integrity=\"sha384-pprn3073KE6tl6bjs2QrFaJGz5/SUsLqktiwsUTF55Jfv3qYSDhgCecCxMW52nD2\" crossorigin=\"anonymous\"></script>
</body>

</html>
", "mainPage.twig", "/var/www/html/admin/templates/mainPage.twig");
    }
}
