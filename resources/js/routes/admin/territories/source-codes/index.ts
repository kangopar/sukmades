import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../../../wayfinder'
/**
* @see \App\Http\Controllers\Access\TerritoryController::store
 * @see app/Http/Controllers/Access/TerritoryController.php:122
 * @route '/admin/wilayah/{territory}/kode-sumber'
 */
export const store = (args: { territory: number | { id: number } } | [territory: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(args, options),
    method: 'post',
})

store.definition = {
    methods: ["post"],
    url: '/admin/wilayah/{territory}/kode-sumber',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Access\TerritoryController::store
 * @see app/Http/Controllers/Access/TerritoryController.php:122
 * @route '/admin/wilayah/{territory}/kode-sumber'
 */
store.url = (args: { territory: number | { id: number } } | [territory: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { territory: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { territory: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    territory: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        territory: typeof args.territory === 'object'
                ? args.territory.id
                : args.territory,
                }

    return store.definition.url
            .replace('{territory}', parsedArgs.territory.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Access\TerritoryController::store
 * @see app/Http/Controllers/Access/TerritoryController.php:122
 * @route '/admin/wilayah/{territory}/kode-sumber'
 */
store.post = (args: { territory: number | { id: number } } | [territory: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Access\TerritoryController::store
 * @see app/Http/Controllers/Access/TerritoryController.php:122
 * @route '/admin/wilayah/{territory}/kode-sumber'
 */
    const storeForm = (args: { territory: number | { id: number } } | [territory: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: store.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Access\TerritoryController::store
 * @see app/Http/Controllers/Access/TerritoryController.php:122
 * @route '/admin/wilayah/{territory}/kode-sumber'
 */
        storeForm.post = (args: { territory: number | { id: number } } | [territory: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: store.url(args, options),
            method: 'post',
        })
    
    store.form = storeForm
const sourceCodes = {
    store: Object.assign(store, store),
}

export default sourceCodes