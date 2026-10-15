import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition } from './../../../../wayfinder'
/**
* @see \App\Http\Controllers\DemoTerritoryOptionsController::__invoke
 * @see app/Http/Controllers/DemoTerritoryOptionsController.php:12
 * @route '/demo/admin/wilayah-opsi'
 */
const DemoTerritoryOptionsController = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: DemoTerritoryOptionsController.url(options),
    method: 'get',
})

DemoTerritoryOptionsController.definition = {
    methods: ["get","head"],
    url: '/demo/admin/wilayah-opsi',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\DemoTerritoryOptionsController::__invoke
 * @see app/Http/Controllers/DemoTerritoryOptionsController.php:12
 * @route '/demo/admin/wilayah-opsi'
 */
DemoTerritoryOptionsController.url = (options?: RouteQueryOptions) => {
    return DemoTerritoryOptionsController.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\DemoTerritoryOptionsController::__invoke
 * @see app/Http/Controllers/DemoTerritoryOptionsController.php:12
 * @route '/demo/admin/wilayah-opsi'
 */
DemoTerritoryOptionsController.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: DemoTerritoryOptionsController.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\DemoTerritoryOptionsController::__invoke
 * @see app/Http/Controllers/DemoTerritoryOptionsController.php:12
 * @route '/demo/admin/wilayah-opsi'
 */
DemoTerritoryOptionsController.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: DemoTerritoryOptionsController.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\DemoTerritoryOptionsController::__invoke
 * @see app/Http/Controllers/DemoTerritoryOptionsController.php:12
 * @route '/demo/admin/wilayah-opsi'
 */
    const DemoTerritoryOptionsControllerForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: DemoTerritoryOptionsController.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\DemoTerritoryOptionsController::__invoke
 * @see app/Http/Controllers/DemoTerritoryOptionsController.php:12
 * @route '/demo/admin/wilayah-opsi'
 */
        DemoTerritoryOptionsControllerForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: DemoTerritoryOptionsController.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\DemoTerritoryOptionsController::__invoke
 * @see app/Http/Controllers/DemoTerritoryOptionsController.php:12
 * @route '/demo/admin/wilayah-opsi'
 */
        DemoTerritoryOptionsControllerForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: DemoTerritoryOptionsController.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    DemoTerritoryOptionsController.form = DemoTerritoryOptionsControllerForm
export default DemoTerritoryOptionsController