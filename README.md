# Openverse bundle

Symfony integration for `survos/openverse-client`. Install with `composer require survos/openverse-bundle`. Enable FrameworkBundle's HTTP client. Flex handles bundle registration. In a non-Flex kernel, register `Survos\Kit\SurvosKitBundle` and `Survos\OpenverseBundle\SurvosOpenverseBundle`.

Inject `Survos\Openverse\OpenverseClient` into a controller, command or provider. Anonymous access uses the default API URL. To supply a current bearer token, configure an application secret and reference it in Symfony configuration.

```yaml
# config/packages/survos_openverse.yaml
survos_openverse:
    base_uri: 'https://api.openverse.org/v1/'
    access_token: '%env(OPENVERSE_ACCESS_TOKEN)%'
```

The standalone client README documents operations, pagination and attribution. The bundle uses the application's `http_client` service. An application's selected HTTP client decorations also apply to it. Run `vendor/bin/phpunit tests` to boot a test kernel and exercise a configured request.
