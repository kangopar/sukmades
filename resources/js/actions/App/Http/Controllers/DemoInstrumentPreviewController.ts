import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../../../wayfinder'
/**
* @see \App\Http\Controllers\DemoInstrumentPreviewController::__invoke
 * @see app/Http/Controllers/DemoInstrumentPreviewController.php:11
 * @route '/demo/admin/instrumen-draf/{version}'
 */
const DemoInstrumentPreviewController = (args: { version: number | { id: number } } | [version: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: DemoInstrumentPreviewController.url(args, options),
    method: 'get',
})

DemoInstrumentPreviewController.definition = {
    methods: ["get","head"],
    url: '/demo/admin/instrumen-draf/{version}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\DemoInstrumentPreviewController::__invoke
 * @see app/Http/Controllers/DemoInstrumentPreviewController.php:11
 * @route '/demo/admin/instrumen-draf/{version}'
 */
DemoInstrumentPreviewController.url = (args: { version: number | { id: number } } | [version: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { version: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { version: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    version: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        version: typeof args.version === 'object'
                ? args.version.id
                : args.version,
                }

    return DemoInstrumentPreviewController.definition.url
            .replace('{version}', parsedArgs.version.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\DemoInstrumentPreviewController::__invoke
 * @see app/Http/Controllers/DemoInstrumentPreviewController.php:11
 * @route '/demo/admin/instrumen-draf/{version}'
 */
DemoInstrumentPreviewController.get = (args: { version: number | { id: number } } | [version: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: DemoInstrumentPreviewController.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\DemoInstrumentPreviewController::__invoke
 * @see app/Http/Controllers/DemoInstrumentPreviewController.php:11
 * @route '/demo/admin/instrumen-draf/{version}'
 */
DemoInstrumentPreviewController.head = (args: { version: number | { id: number } } | [version: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: DemoInstrumentPreviewController.url(args, options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\DemoInstrumentPreviewController::__invoke
 * @see app/Http/Controllers/DemoInstrumentPreviewController.php:11
 * @route '/demo/admin/instrumen-draf/{version}'
 */
    const DemoInstrumentPreviewControllerForm = (args: { version: number | { id: number } } | [version: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: DemoInstrumentPreviewController.url(args, options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\DemoInstrumentPreviewController::__invoke
 * @see app/Http/Controllers/DemoInstrumentPreviewController.php:11
 * @route '/demo/admin/instrumen-draf/{version}'
 */
        DemoInstrumentPreviewControllerForm.get = (args: { version: number | { id: number } } | [version: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: DemoInstrumentPreviewController.url(args, options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\DemoInstrumentPreviewController::__invoke
 * @see app/Http/Controllers/DemoInstrumentPreviewController.php:11
 * @route '/demo/admin/instrumen-draf/{version}'
 */
        DemoInstrumentPreviewControllerForm.head = (args: { version: number | { id: number } } | [version: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: DemoInstrumentPreviewController.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    DemoInstrumentPreviewController.form = DemoInstrumentPreviewControllerForm
export default DemoInstrumentPreviewController