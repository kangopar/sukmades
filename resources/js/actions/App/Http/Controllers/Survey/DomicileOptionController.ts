import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition } from './../../../../../wayfinder'
/**
* @see \App\Http\Controllers\Survey\DomicileOptionController::__invoke
 * @see app/Http/Controllers/Survey/DomicileOptionController.php:12
 * @route '/domisili'
 */
const DomicileOptionController = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: DomicileOptionController.url(options),
    method: 'get',
})

DomicileOptionController.definition = {
    methods: ["get","head"],
    url: '/domisili',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Survey\DomicileOptionController::__invoke
 * @see app/Http/Controllers/Survey/DomicileOptionController.php:12
 * @route '/domisili'
 */
DomicileOptionController.url = (options?: RouteQueryOptions) => {
    return DomicileOptionController.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Survey\DomicileOptionController::__invoke
 * @see app/Http/Controllers/Survey/DomicileOptionController.php:12
 * @route '/domisili'
 */
DomicileOptionController.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: DomicileOptionController.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Survey\DomicileOptionController::__invoke
 * @see app/Http/Controllers/Survey/DomicileOptionController.php:12
 * @route '/domisili'
 */
DomicileOptionController.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: DomicileOptionController.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Survey\DomicileOptionController::__invoke
 * @see app/Http/Controllers/Survey/DomicileOptionController.php:12
 * @route '/domisili'
 */
    const DomicileOptionControllerForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: DomicileOptionController.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Survey\DomicileOptionController::__invoke
 * @see app/Http/Controllers/Survey/DomicileOptionController.php:12
 * @route '/domisili'
 */
        DomicileOptionControllerForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: DomicileOptionController.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Survey\DomicileOptionController::__invoke
 * @see app/Http/Controllers/Survey/DomicileOptionController.php:12
 * @route '/domisili'
 */
        DomicileOptionControllerForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: DomicileOptionController.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    DomicileOptionController.form = DomicileOptionControllerForm
export default DomicileOptionController