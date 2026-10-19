import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../../../wayfinder'
/**
* @see \App\Http\Controllers\Master\InstrumentController::add
 * @see app/Http/Controllers/Master/InstrumentController.php:193
 * @route '/admin/instrumen/{version}/unsur-baru'
 */
export const add = (args: { version: number | { id: number } } | [version: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: add.url(args, options),
    method: 'post',
})

add.definition = {
    methods: ["post"],
    url: '/admin/instrumen/{version}/unsur-baru',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Master\InstrumentController::add
 * @see app/Http/Controllers/Master/InstrumentController.php:193
 * @route '/admin/instrumen/{version}/unsur-baru'
 */
add.url = (args: { version: number | { id: number } } | [version: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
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

    return add.definition.url
            .replace('{version}', parsedArgs.version.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Master\InstrumentController::add
 * @see app/Http/Controllers/Master/InstrumentController.php:193
 * @route '/admin/instrumen/{version}/unsur-baru'
 */
add.post = (args: { version: number | { id: number } } | [version: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: add.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Master\InstrumentController::add
 * @see app/Http/Controllers/Master/InstrumentController.php:193
 * @route '/admin/instrumen/{version}/unsur-baru'
 */
    const addForm = (args: { version: number | { id: number } } | [version: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: add.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Master\InstrumentController::add
 * @see app/Http/Controllers/Master/InstrumentController.php:193
 * @route '/admin/instrumen/{version}/unsur-baru'
 */
        addForm.post = (args: { version: number | { id: number } } | [version: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: add.url(args, options),
            method: 'post',
        })
    
    add.form = addForm
const elements = {
    add: Object.assign(add, add),
}

export default elements