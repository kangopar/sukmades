import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition } from './../../../../../wayfinder'
/**
* @see \App\Http\Controllers\Master\FollowUpController::index
 * @see app/Http/Controllers/Master/FollowUpController.php:21
 * @route '/admin/tindak-lanjut'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/admin/tindak-lanjut',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Master\FollowUpController::index
 * @see app/Http/Controllers/Master/FollowUpController.php:21
 * @route '/admin/tindak-lanjut'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Master\FollowUpController::index
 * @see app/Http/Controllers/Master/FollowUpController.php:21
 * @route '/admin/tindak-lanjut'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Master\FollowUpController::index
 * @see app/Http/Controllers/Master/FollowUpController.php:21
 * @route '/admin/tindak-lanjut'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Master\FollowUpController::index
 * @see app/Http/Controllers/Master/FollowUpController.php:21
 * @route '/admin/tindak-lanjut'
 */
    const indexForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: index.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Master\FollowUpController::index
 * @see app/Http/Controllers/Master/FollowUpController.php:21
 * @route '/admin/tindak-lanjut'
 */
        indexForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: index.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Master\FollowUpController::index
 * @see app/Http/Controllers/Master/FollowUpController.php:21
 * @route '/admin/tindak-lanjut'
 */
        indexForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: index.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    index.form = indexForm
/**
* @see \App\Http\Controllers\Master\FollowUpController::store
 * @see app/Http/Controllers/Master/FollowUpController.php:47
 * @route '/admin/tindak-lanjut'
 */
export const store = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
})

store.definition = {
    methods: ["post"],
    url: '/admin/tindak-lanjut',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Master\FollowUpController::store
 * @see app/Http/Controllers/Master/FollowUpController.php:47
 * @route '/admin/tindak-lanjut'
 */
store.url = (options?: RouteQueryOptions) => {
    return store.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Master\FollowUpController::store
 * @see app/Http/Controllers/Master/FollowUpController.php:47
 * @route '/admin/tindak-lanjut'
 */
store.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Master\FollowUpController::store
 * @see app/Http/Controllers/Master/FollowUpController.php:47
 * @route '/admin/tindak-lanjut'
 */
    const storeForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: store.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Master\FollowUpController::store
 * @see app/Http/Controllers/Master/FollowUpController.php:47
 * @route '/admin/tindak-lanjut'
 */
        storeForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: store.url(options),
            method: 'post',
        })
    
    store.form = storeForm
/**
* @see \App\Http\Controllers\Master\FollowUpController::close
 * @see app/Http/Controllers/Master/FollowUpController.php:70
 * @route '/admin/tindak-lanjut/tutup'
 */
export const close = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: close.url(options),
    method: 'post',
})

close.definition = {
    methods: ["post"],
    url: '/admin/tindak-lanjut/tutup',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Master\FollowUpController::close
 * @see app/Http/Controllers/Master/FollowUpController.php:70
 * @route '/admin/tindak-lanjut/tutup'
 */
close.url = (options?: RouteQueryOptions) => {
    return close.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Master\FollowUpController::close
 * @see app/Http/Controllers/Master/FollowUpController.php:70
 * @route '/admin/tindak-lanjut/tutup'
 */
close.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: close.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Master\FollowUpController::close
 * @see app/Http/Controllers/Master/FollowUpController.php:70
 * @route '/admin/tindak-lanjut/tutup'
 */
    const closeForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: close.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Master\FollowUpController::close
 * @see app/Http/Controllers/Master/FollowUpController.php:70
 * @route '/admin/tindak-lanjut/tutup'
 */
        closeForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: close.url(options),
            method: 'post',
        })
    
    close.form = closeForm
/**
* @see \App\Http\Controllers\Master\FollowUpController::audits
 * @see app/Http/Controllers/Master/FollowUpController.php:97
 * @route '/admin/audit-operasional'
 */
export const audits = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: audits.url(options),
    method: 'get',
})

audits.definition = {
    methods: ["get","head"],
    url: '/admin/audit-operasional',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Master\FollowUpController::audits
 * @see app/Http/Controllers/Master/FollowUpController.php:97
 * @route '/admin/audit-operasional'
 */
audits.url = (options?: RouteQueryOptions) => {
    return audits.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Master\FollowUpController::audits
 * @see app/Http/Controllers/Master/FollowUpController.php:97
 * @route '/admin/audit-operasional'
 */
audits.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: audits.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Master\FollowUpController::audits
 * @see app/Http/Controllers/Master/FollowUpController.php:97
 * @route '/admin/audit-operasional'
 */
audits.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: audits.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Master\FollowUpController::audits
 * @see app/Http/Controllers/Master/FollowUpController.php:97
 * @route '/admin/audit-operasional'
 */
    const auditsForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: audits.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Master\FollowUpController::audits
 * @see app/Http/Controllers/Master/FollowUpController.php:97
 * @route '/admin/audit-operasional'
 */
        auditsForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: audits.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Master\FollowUpController::audits
 * @see app/Http/Controllers/Master/FollowUpController.php:97
 * @route '/admin/audit-operasional'
 */
        auditsForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: audits.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    audits.form = auditsForm
const FollowUpController = { index, store, close, audits }

export default FollowUpController