import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition } from './../../wayfinder'
/**
* @see \App\Http\Controllers\Survey\DomicileOptionController::__invoke
 * @see app/Http/Controllers/Survey/DomicileOptionController.php:12
 * @route '/domisili'
 */
export const options = (routeOptions?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: options.url(routeOptions),
    method: 'get',
})

options.definition = {
    methods: ["get","head"],
    url: '/domisili',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Survey\DomicileOptionController::__invoke
 * @see app/Http/Controllers/Survey/DomicileOptionController.php:12
 * @route '/domisili'
 */
options.url = (routeOptions?: RouteQueryOptions) => {
    return options.definition.url
 + queryParams(routeOptions)
}

/**
* @see \App\Http\Controllers\Survey\DomicileOptionController::__invoke
 * @see app/Http/Controllers/Survey/DomicileOptionController.php:12
 * @route '/domisili'
 */
options.get = (routeOptions?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: options.url(routeOptions),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Survey\DomicileOptionController::__invoke
 * @see app/Http/Controllers/Survey/DomicileOptionController.php:12
 * @route '/domisili'
 */
options.head = (routeOptions?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: options.url(routeOptions),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Survey\DomicileOptionController::__invoke
 * @see app/Http/Controllers/Survey/DomicileOptionController.php:12
 * @route '/domisili'
 */
    const optionsForm = (routeOptions?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: options.url(
            
                            routeOptions
                   ),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Survey\DomicileOptionController::__invoke
 * @see app/Http/Controllers/Survey/DomicileOptionController.php:12
 * @route '/domisili'
 */
        optionsForm.get = (routeOptions?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: options.url(
                
                                routeOptions
                           ),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Survey\DomicileOptionController::__invoke
 * @see app/Http/Controllers/Survey/DomicileOptionController.php:12
 * @route '/domisili'
 */
        optionsForm.head = (routeOptions?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: options.url({
                        [routeOptions?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(routeOptions?.query ?? routeOptions?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    options.form = optionsForm
const domicile = {
    options: Object.assign(options, options),
}

export default domicile