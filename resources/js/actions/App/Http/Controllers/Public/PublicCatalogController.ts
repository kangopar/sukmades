import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition } from './../../../../../wayfinder'
/**
* @see \App\Http\Controllers\Public\PublicCatalogController::services
 * @see app/Http/Controllers/Public/PublicCatalogController.php:13
 * @route '/layanan'
 */
export const services = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: services.url(options),
    method: 'get',
})

services.definition = {
    methods: ["get","head"],
    url: '/layanan',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Public\PublicCatalogController::services
 * @see app/Http/Controllers/Public/PublicCatalogController.php:13
 * @route '/layanan'
 */
services.url = (options?: RouteQueryOptions) => {
    return services.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Public\PublicCatalogController::services
 * @see app/Http/Controllers/Public/PublicCatalogController.php:13
 * @route '/layanan'
 */
services.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: services.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Public\PublicCatalogController::services
 * @see app/Http/Controllers/Public/PublicCatalogController.php:13
 * @route '/layanan'
 */
services.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: services.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Public\PublicCatalogController::services
 * @see app/Http/Controllers/Public/PublicCatalogController.php:13
 * @route '/layanan'
 */
    const servicesForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: services.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Public\PublicCatalogController::services
 * @see app/Http/Controllers/Public/PublicCatalogController.php:13
 * @route '/layanan'
 */
        servicesForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: services.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Public\PublicCatalogController::services
 * @see app/Http/Controllers/Public/PublicCatalogController.php:13
 * @route '/layanan'
 */
        servicesForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: services.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    services.form = servicesForm
/**
* @see \App\Http\Controllers\Public\PublicCatalogController::results
 * @see app/Http/Controllers/Public/PublicCatalogController.php:22
 * @route '/hasil'
 */
export const results = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: results.url(options),
    method: 'get',
})

results.definition = {
    methods: ["get","head"],
    url: '/hasil',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Public\PublicCatalogController::results
 * @see app/Http/Controllers/Public/PublicCatalogController.php:22
 * @route '/hasil'
 */
results.url = (options?: RouteQueryOptions) => {
    return results.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Public\PublicCatalogController::results
 * @see app/Http/Controllers/Public/PublicCatalogController.php:22
 * @route '/hasil'
 */
results.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: results.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Public\PublicCatalogController::results
 * @see app/Http/Controllers/Public/PublicCatalogController.php:22
 * @route '/hasil'
 */
results.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: results.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Public\PublicCatalogController::results
 * @see app/Http/Controllers/Public/PublicCatalogController.php:22
 * @route '/hasil'
 */
    const resultsForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: results.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Public\PublicCatalogController::results
 * @see app/Http/Controllers/Public/PublicCatalogController.php:22
 * @route '/hasil'
 */
        resultsForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: results.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Public\PublicCatalogController::results
 * @see app/Http/Controllers/Public/PublicCatalogController.php:22
 * @route '/hasil'
 */
        resultsForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: results.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    results.form = resultsForm
const PublicCatalogController = { services, results }

export default PublicCatalogController