import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition } from './../../../../../wayfinder'
/**
* @see \App\Http\Controllers\Public\PublicFaqController::__invoke
 * @see app/Http/Controllers/Public/PublicFaqController.php:12
 * @route '/faq'
 */
const PublicFaqController = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: PublicFaqController.url(options),
    method: 'get',
})

PublicFaqController.definition = {
    methods: ["get","head"],
    url: '/faq',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Public\PublicFaqController::__invoke
 * @see app/Http/Controllers/Public/PublicFaqController.php:12
 * @route '/faq'
 */
PublicFaqController.url = (options?: RouteQueryOptions) => {
    return PublicFaqController.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Public\PublicFaqController::__invoke
 * @see app/Http/Controllers/Public/PublicFaqController.php:12
 * @route '/faq'
 */
PublicFaqController.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: PublicFaqController.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Public\PublicFaqController::__invoke
 * @see app/Http/Controllers/Public/PublicFaqController.php:12
 * @route '/faq'
 */
PublicFaqController.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: PublicFaqController.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Public\PublicFaqController::__invoke
 * @see app/Http/Controllers/Public/PublicFaqController.php:12
 * @route '/faq'
 */
    const PublicFaqControllerForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: PublicFaqController.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Public\PublicFaqController::__invoke
 * @see app/Http/Controllers/Public/PublicFaqController.php:12
 * @route '/faq'
 */
        PublicFaqControllerForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: PublicFaqController.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Public\PublicFaqController::__invoke
 * @see app/Http/Controllers/Public/PublicFaqController.php:12
 * @route '/faq'
 */
        PublicFaqControllerForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: PublicFaqController.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    PublicFaqController.form = PublicFaqControllerForm
export default PublicFaqController