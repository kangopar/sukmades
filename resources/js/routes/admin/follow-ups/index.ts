import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../../wayfinder'
import files from './files'
/**
* @see \App\Http\Controllers\Master\FollowUpController::index
 * @see app/Http/Controllers/Master/FollowUpController.php:34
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
 * @see app/Http/Controllers/Master/FollowUpController.php:34
 * @route '/admin/tindak-lanjut'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Master\FollowUpController::index
 * @see app/Http/Controllers/Master/FollowUpController.php:34
 * @route '/admin/tindak-lanjut'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Master\FollowUpController::index
 * @see app/Http/Controllers/Master/FollowUpController.php:34
 * @route '/admin/tindak-lanjut'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Master\FollowUpController::index
 * @see app/Http/Controllers/Master/FollowUpController.php:34
 * @route '/admin/tindak-lanjut'
 */
    const indexForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: index.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Master\FollowUpController::index
 * @see app/Http/Controllers/Master/FollowUpController.php:34
 * @route '/admin/tindak-lanjut'
 */
        indexForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: index.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Master\FollowUpController::index
 * @see app/Http/Controllers/Master/FollowUpController.php:34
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
 * @see app/Http/Controllers/Master/FollowUpController.php:113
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
 * @see app/Http/Controllers/Master/FollowUpController.php:113
 * @route '/admin/tindak-lanjut'
 */
store.url = (options?: RouteQueryOptions) => {
    return store.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Master\FollowUpController::store
 * @see app/Http/Controllers/Master/FollowUpController.php:113
 * @route '/admin/tindak-lanjut'
 */
store.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Master\FollowUpController::store
 * @see app/Http/Controllers/Master/FollowUpController.php:113
 * @route '/admin/tindak-lanjut'
 */
    const storeForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: store.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Master\FollowUpController::store
 * @see app/Http/Controllers/Master/FollowUpController.php:113
 * @route '/admin/tindak-lanjut'
 */
        storeForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: store.url(options),
            method: 'post',
        })
    
    store.form = storeForm
/**
* @see \App\Http\Controllers\Master\FollowUpController::close
 * @see app/Http/Controllers/Master/FollowUpController.php:250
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
 * @see app/Http/Controllers/Master/FollowUpController.php:250
 * @route '/admin/tindak-lanjut/tutup'
 */
close.url = (options?: RouteQueryOptions) => {
    return close.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Master\FollowUpController::close
 * @see app/Http/Controllers/Master/FollowUpController.php:250
 * @route '/admin/tindak-lanjut/tutup'
 */
close.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: close.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Master\FollowUpController::close
 * @see app/Http/Controllers/Master/FollowUpController.php:250
 * @route '/admin/tindak-lanjut/tutup'
 */
    const closeForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: close.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Master\FollowUpController::close
 * @see app/Http/Controllers/Master/FollowUpController.php:250
 * @route '/admin/tindak-lanjut/tutup'
 */
        closeForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: close.url(options),
            method: 'post',
        })
    
    close.form = closeForm
/**
* @see \App\Http\Controllers\Master\FollowUpController::show
 * @see app/Http/Controllers/Master/FollowUpController.php:75
 * @route '/admin/tindak-lanjut/{followUp}'
 */
export const show = (args: { followUp: number | { id: number } } | [followUp: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
})

show.definition = {
    methods: ["get","head"],
    url: '/admin/tindak-lanjut/{followUp}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Master\FollowUpController::show
 * @see app/Http/Controllers/Master/FollowUpController.php:75
 * @route '/admin/tindak-lanjut/{followUp}'
 */
show.url = (args: { followUp: number | { id: number } } | [followUp: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { followUp: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { followUp: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    followUp: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        followUp: typeof args.followUp === 'object'
                ? args.followUp.id
                : args.followUp,
                }

    return show.definition.url
            .replace('{followUp}', parsedArgs.followUp.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Master\FollowUpController::show
 * @see app/Http/Controllers/Master/FollowUpController.php:75
 * @route '/admin/tindak-lanjut/{followUp}'
 */
show.get = (args: { followUp: number | { id: number } } | [followUp: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Master\FollowUpController::show
 * @see app/Http/Controllers/Master/FollowUpController.php:75
 * @route '/admin/tindak-lanjut/{followUp}'
 */
show.head = (args: { followUp: number | { id: number } } | [followUp: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: show.url(args, options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Master\FollowUpController::show
 * @see app/Http/Controllers/Master/FollowUpController.php:75
 * @route '/admin/tindak-lanjut/{followUp}'
 */
    const showForm = (args: { followUp: number | { id: number } } | [followUp: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: show.url(args, options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Master\FollowUpController::show
 * @see app/Http/Controllers/Master/FollowUpController.php:75
 * @route '/admin/tindak-lanjut/{followUp}'
 */
        showForm.get = (args: { followUp: number | { id: number } } | [followUp: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: show.url(args, options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Master\FollowUpController::show
 * @see app/Http/Controllers/Master/FollowUpController.php:75
 * @route '/admin/tindak-lanjut/{followUp}'
 */
        showForm.head = (args: { followUp: number | { id: number } } | [followUp: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: show.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    show.form = showForm
/**
* @see \App\Http\Controllers\Master\FollowUpController::progress
 * @see app/Http/Controllers/Master/FollowUpController.php:155
 * @route '/admin/tindak-lanjut/{followUp}/progres'
 */
export const progress = (args: { followUp: number | { id: number } } | [followUp: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: progress.url(args, options),
    method: 'post',
})

progress.definition = {
    methods: ["post"],
    url: '/admin/tindak-lanjut/{followUp}/progres',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Master\FollowUpController::progress
 * @see app/Http/Controllers/Master/FollowUpController.php:155
 * @route '/admin/tindak-lanjut/{followUp}/progres'
 */
progress.url = (args: { followUp: number | { id: number } } | [followUp: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { followUp: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { followUp: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    followUp: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        followUp: typeof args.followUp === 'object'
                ? args.followUp.id
                : args.followUp,
                }

    return progress.definition.url
            .replace('{followUp}', parsedArgs.followUp.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Master\FollowUpController::progress
 * @see app/Http/Controllers/Master/FollowUpController.php:155
 * @route '/admin/tindak-lanjut/{followUp}/progres'
 */
progress.post = (args: { followUp: number | { id: number } } | [followUp: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: progress.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Master\FollowUpController::progress
 * @see app/Http/Controllers/Master/FollowUpController.php:155
 * @route '/admin/tindak-lanjut/{followUp}/progres'
 */
    const progressForm = (args: { followUp: number | { id: number } } | [followUp: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: progress.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Master\FollowUpController::progress
 * @see app/Http/Controllers/Master/FollowUpController.php:155
 * @route '/admin/tindak-lanjut/{followUp}/progres'
 */
        progressForm.post = (args: { followUp: number | { id: number } } | [followUp: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: progress.url(args, options),
            method: 'post',
        })
    
    progress.form = progressForm
/**
* @see \App\Http\Controllers\Master\FollowUpController::transition
 * @see app/Http/Controllers/Master/FollowUpController.php:168
 * @route '/admin/tindak-lanjut/{followUp}/status'
 */
export const transition = (args: { followUp: number | { id: number } } | [followUp: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: transition.url(args, options),
    method: 'post',
})

transition.definition = {
    methods: ["post"],
    url: '/admin/tindak-lanjut/{followUp}/status',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Master\FollowUpController::transition
 * @see app/Http/Controllers/Master/FollowUpController.php:168
 * @route '/admin/tindak-lanjut/{followUp}/status'
 */
transition.url = (args: { followUp: number | { id: number } } | [followUp: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { followUp: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { followUp: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    followUp: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        followUp: typeof args.followUp === 'object'
                ? args.followUp.id
                : args.followUp,
                }

    return transition.definition.url
            .replace('{followUp}', parsedArgs.followUp.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Master\FollowUpController::transition
 * @see app/Http/Controllers/Master/FollowUpController.php:168
 * @route '/admin/tindak-lanjut/{followUp}/status'
 */
transition.post = (args: { followUp: number | { id: number } } | [followUp: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: transition.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Master\FollowUpController::transition
 * @see app/Http/Controllers/Master/FollowUpController.php:168
 * @route '/admin/tindak-lanjut/{followUp}/status'
 */
    const transitionForm = (args: { followUp: number | { id: number } } | [followUp: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: transition.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Master\FollowUpController::transition
 * @see app/Http/Controllers/Master/FollowUpController.php:168
 * @route '/admin/tindak-lanjut/{followUp}/status'
 */
        transitionForm.post = (args: { followUp: number | { id: number } } | [followUp: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: transition.url(args, options),
            method: 'post',
        })
    
    transition.form = transitionForm
/**
* @see \App\Http\Controllers\Master\FollowUpController::evidence
 * @see app/Http/Controllers/Master/FollowUpController.php:190
 * @route '/admin/tindak-lanjut/{followUp}/bukti'
 */
export const evidence = (args: { followUp: number | { id: number } } | [followUp: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: evidence.url(args, options),
    method: 'post',
})

evidence.definition = {
    methods: ["post"],
    url: '/admin/tindak-lanjut/{followUp}/bukti',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Master\FollowUpController::evidence
 * @see app/Http/Controllers/Master/FollowUpController.php:190
 * @route '/admin/tindak-lanjut/{followUp}/bukti'
 */
evidence.url = (args: { followUp: number | { id: number } } | [followUp: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { followUp: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { followUp: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    followUp: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        followUp: typeof args.followUp === 'object'
                ? args.followUp.id
                : args.followUp,
                }

    return evidence.definition.url
            .replace('{followUp}', parsedArgs.followUp.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Master\FollowUpController::evidence
 * @see app/Http/Controllers/Master/FollowUpController.php:190
 * @route '/admin/tindak-lanjut/{followUp}/bukti'
 */
evidence.post = (args: { followUp: number | { id: number } } | [followUp: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: evidence.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Master\FollowUpController::evidence
 * @see app/Http/Controllers/Master/FollowUpController.php:190
 * @route '/admin/tindak-lanjut/{followUp}/bukti'
 */
    const evidenceForm = (args: { followUp: number | { id: number } } | [followUp: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: evidence.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Master\FollowUpController::evidence
 * @see app/Http/Controllers/Master/FollowUpController.php:190
 * @route '/admin/tindak-lanjut/{followUp}/bukti'
 */
        evidenceForm.post = (args: { followUp: number | { id: number } } | [followUp: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: evidence.url(args, options),
            method: 'post',
        })
    
    evidence.form = evidenceForm
const followUps = {
    index: Object.assign(index, index),
store: Object.assign(store, store),
close: Object.assign(close, close),
show: Object.assign(show, show),
progress: Object.assign(progress, progress),
transition: Object.assign(transition, transition),
evidence: Object.assign(evidence, evidence),
files: Object.assign(files, files),
}

export default followUps