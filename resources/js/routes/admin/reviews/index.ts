import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../../wayfinder'
/**
* @see \App\Http\Controllers\Access\ReviewController::store
 * @see app/Http/Controllers/Access/ReviewController.php:17
 * @route '/admin/tinjauan'
 */
export const store = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
})

store.definition = {
    methods: ["post"],
    url: '/admin/tinjauan',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Access\ReviewController::store
 * @see app/Http/Controllers/Access/ReviewController.php:17
 * @route '/admin/tinjauan'
 */
store.url = (options?: RouteQueryOptions) => {
    return store.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Access\ReviewController::store
 * @see app/Http/Controllers/Access/ReviewController.php:17
 * @route '/admin/tinjauan'
 */
store.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Access\ReviewController::store
 * @see app/Http/Controllers/Access/ReviewController.php:17
 * @route '/admin/tinjauan'
 */
    const storeForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: store.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Access\ReviewController::store
 * @see app/Http/Controllers/Access/ReviewController.php:17
 * @route '/admin/tinjauan'
 */
        storeForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: store.url(options),
            method: 'post',
        })
    
    store.form = storeForm
/**
* @see \App\Http\Controllers\Access\ReviewController::approve
 * @see app/Http/Controllers/Access/ReviewController.php:39
 * @route '/admin/tinjauan/{submission}/setujui'
 */
export const approve = (args: { submission: number | { id: number } } | [submission: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: approve.url(args, options),
    method: 'post',
})

approve.definition = {
    methods: ["post"],
    url: '/admin/tinjauan/{submission}/setujui',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Access\ReviewController::approve
 * @see app/Http/Controllers/Access/ReviewController.php:39
 * @route '/admin/tinjauan/{submission}/setujui'
 */
approve.url = (args: { submission: number | { id: number } } | [submission: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { submission: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { submission: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    submission: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        submission: typeof args.submission === 'object'
                ? args.submission.id
                : args.submission,
                }

    return approve.definition.url
            .replace('{submission}', parsedArgs.submission.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Access\ReviewController::approve
 * @see app/Http/Controllers/Access/ReviewController.php:39
 * @route '/admin/tinjauan/{submission}/setujui'
 */
approve.post = (args: { submission: number | { id: number } } | [submission: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: approve.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Access\ReviewController::approve
 * @see app/Http/Controllers/Access/ReviewController.php:39
 * @route '/admin/tinjauan/{submission}/setujui'
 */
    const approveForm = (args: { submission: number | { id: number } } | [submission: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: approve.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Access\ReviewController::approve
 * @see app/Http/Controllers/Access/ReviewController.php:39
 * @route '/admin/tinjauan/{submission}/setujui'
 */
        approveForm.post = (args: { submission: number | { id: number } } | [submission: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: approve.url(args, options),
            method: 'post',
        })
    
    approve.form = approveForm
const reviews = {
    store: Object.assign(store, store),
approve: Object.assign(approve, approve),
}

export default reviews