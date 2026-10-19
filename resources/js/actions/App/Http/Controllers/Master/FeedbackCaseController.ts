import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../../../../wayfinder'
/**
* @see \App\Http\Controllers\Master\FeedbackCaseController::comments
 * @see app/Http/Controllers/Master/FeedbackCaseController.php:30
 * @route '/admin/kritik-saran'
 */
export const comments = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: comments.url(options),
    method: 'get',
})

comments.definition = {
    methods: ["get","head"],
    url: '/admin/kritik-saran',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Master\FeedbackCaseController::comments
 * @see app/Http/Controllers/Master/FeedbackCaseController.php:30
 * @route '/admin/kritik-saran'
 */
comments.url = (options?: RouteQueryOptions) => {
    return comments.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Master\FeedbackCaseController::comments
 * @see app/Http/Controllers/Master/FeedbackCaseController.php:30
 * @route '/admin/kritik-saran'
 */
comments.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: comments.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Master\FeedbackCaseController::comments
 * @see app/Http/Controllers/Master/FeedbackCaseController.php:30
 * @route '/admin/kritik-saran'
 */
comments.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: comments.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Master\FeedbackCaseController::comments
 * @see app/Http/Controllers/Master/FeedbackCaseController.php:30
 * @route '/admin/kritik-saran'
 */
    const commentsForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: comments.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Master\FeedbackCaseController::comments
 * @see app/Http/Controllers/Master/FeedbackCaseController.php:30
 * @route '/admin/kritik-saran'
 */
        commentsForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: comments.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Master\FeedbackCaseController::comments
 * @see app/Http/Controllers/Master/FeedbackCaseController.php:30
 * @route '/admin/kritik-saran'
 */
        commentsForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: comments.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    comments.form = commentsForm
/**
* @see \App\Http\Controllers\Master\FeedbackCaseController::bulkComments
 * @see app/Http/Controllers/Master/FeedbackCaseController.php:60
 * @route '/admin/kritik-saran/massal'
 */
export const bulkComments = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: bulkComments.url(options),
    method: 'post',
})

bulkComments.definition = {
    methods: ["post"],
    url: '/admin/kritik-saran/massal',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Master\FeedbackCaseController::bulkComments
 * @see app/Http/Controllers/Master/FeedbackCaseController.php:60
 * @route '/admin/kritik-saran/massal'
 */
bulkComments.url = (options?: RouteQueryOptions) => {
    return bulkComments.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Master\FeedbackCaseController::bulkComments
 * @see app/Http/Controllers/Master/FeedbackCaseController.php:60
 * @route '/admin/kritik-saran/massal'
 */
bulkComments.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: bulkComments.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Master\FeedbackCaseController::bulkComments
 * @see app/Http/Controllers/Master/FeedbackCaseController.php:60
 * @route '/admin/kritik-saran/massal'
 */
    const bulkCommentsForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: bulkComments.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Master\FeedbackCaseController::bulkComments
 * @see app/Http/Controllers/Master/FeedbackCaseController.php:60
 * @route '/admin/kritik-saran/massal'
 */
        bulkCommentsForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: bulkComments.url(options),
            method: 'post',
        })
    
    bulkComments.form = bulkCommentsForm
/**
* @see \App\Http\Controllers\Master\FeedbackCaseController::showComment
 * @see app/Http/Controllers/Master/FeedbackCaseController.php:40
 * @route '/admin/kritik-saran/{case}'
 */
export const showComment = (args: { case: number | { id: number } } | [caseParam: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: showComment.url(args, options),
    method: 'get',
})

showComment.definition = {
    methods: ["get","head"],
    url: '/admin/kritik-saran/{case}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Master\FeedbackCaseController::showComment
 * @see app/Http/Controllers/Master/FeedbackCaseController.php:40
 * @route '/admin/kritik-saran/{case}'
 */
showComment.url = (args: { case: number | { id: number } } | [caseParam: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { case: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { case: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    case: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        case: typeof args.case === 'object'
                ? args.case.id
                : args.case,
                }

    return showComment.definition.url
            .replace('{case}', parsedArgs.case.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Master\FeedbackCaseController::showComment
 * @see app/Http/Controllers/Master/FeedbackCaseController.php:40
 * @route '/admin/kritik-saran/{case}'
 */
showComment.get = (args: { case: number | { id: number } } | [caseParam: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: showComment.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Master\FeedbackCaseController::showComment
 * @see app/Http/Controllers/Master/FeedbackCaseController.php:40
 * @route '/admin/kritik-saran/{case}'
 */
showComment.head = (args: { case: number | { id: number } } | [caseParam: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: showComment.url(args, options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Master\FeedbackCaseController::showComment
 * @see app/Http/Controllers/Master/FeedbackCaseController.php:40
 * @route '/admin/kritik-saran/{case}'
 */
    const showCommentForm = (args: { case: number | { id: number } } | [caseParam: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: showComment.url(args, options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Master\FeedbackCaseController::showComment
 * @see app/Http/Controllers/Master/FeedbackCaseController.php:40
 * @route '/admin/kritik-saran/{case}'
 */
        showCommentForm.get = (args: { case: number | { id: number } } | [caseParam: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: showComment.url(args, options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Master\FeedbackCaseController::showComment
 * @see app/Http/Controllers/Master/FeedbackCaseController.php:40
 * @route '/admin/kritik-saran/{case}'
 */
        showCommentForm.head = (args: { case: number | { id: number } } | [caseParam: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: showComment.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    showComment.form = showCommentForm
/**
* @see \App\Http\Controllers\Master\FeedbackCaseController::updateComment
 * @see app/Http/Controllers/Master/FeedbackCaseController.php:50
 * @route '/admin/kritik-saran/{case}'
 */
export const updateComment = (args: { case: number | { id: number } } | [caseParam: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: updateComment.url(args, options),
    method: 'post',
})

updateComment.definition = {
    methods: ["post"],
    url: '/admin/kritik-saran/{case}',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Master\FeedbackCaseController::updateComment
 * @see app/Http/Controllers/Master/FeedbackCaseController.php:50
 * @route '/admin/kritik-saran/{case}'
 */
updateComment.url = (args: { case: number | { id: number } } | [caseParam: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { case: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { case: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    case: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        case: typeof args.case === 'object'
                ? args.case.id
                : args.case,
                }

    return updateComment.definition.url
            .replace('{case}', parsedArgs.case.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Master\FeedbackCaseController::updateComment
 * @see app/Http/Controllers/Master/FeedbackCaseController.php:50
 * @route '/admin/kritik-saran/{case}'
 */
updateComment.post = (args: { case: number | { id: number } } | [caseParam: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: updateComment.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Master\FeedbackCaseController::updateComment
 * @see app/Http/Controllers/Master/FeedbackCaseController.php:50
 * @route '/admin/kritik-saran/{case}'
 */
    const updateCommentForm = (args: { case: number | { id: number } } | [caseParam: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: updateComment.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Master\FeedbackCaseController::updateComment
 * @see app/Http/Controllers/Master/FeedbackCaseController.php:50
 * @route '/admin/kritik-saran/{case}'
 */
        updateCommentForm.post = (args: { case: number | { id: number } } | [caseParam: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: updateComment.url(args, options),
            method: 'post',
        })
    
    updateComment.form = updateCommentForm
/**
* @see \App\Http\Controllers\Master\FeedbackCaseController::reasons
 * @see app/Http/Controllers/Master/FeedbackCaseController.php:35
 * @route '/admin/alasan-nilai-rendah'
 */
export const reasons = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: reasons.url(options),
    method: 'get',
})

reasons.definition = {
    methods: ["get","head"],
    url: '/admin/alasan-nilai-rendah',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Master\FeedbackCaseController::reasons
 * @see app/Http/Controllers/Master/FeedbackCaseController.php:35
 * @route '/admin/alasan-nilai-rendah'
 */
reasons.url = (options?: RouteQueryOptions) => {
    return reasons.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Master\FeedbackCaseController::reasons
 * @see app/Http/Controllers/Master/FeedbackCaseController.php:35
 * @route '/admin/alasan-nilai-rendah'
 */
reasons.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: reasons.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Master\FeedbackCaseController::reasons
 * @see app/Http/Controllers/Master/FeedbackCaseController.php:35
 * @route '/admin/alasan-nilai-rendah'
 */
reasons.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: reasons.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Master\FeedbackCaseController::reasons
 * @see app/Http/Controllers/Master/FeedbackCaseController.php:35
 * @route '/admin/alasan-nilai-rendah'
 */
    const reasonsForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: reasons.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Master\FeedbackCaseController::reasons
 * @see app/Http/Controllers/Master/FeedbackCaseController.php:35
 * @route '/admin/alasan-nilai-rendah'
 */
        reasonsForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: reasons.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Master\FeedbackCaseController::reasons
 * @see app/Http/Controllers/Master/FeedbackCaseController.php:35
 * @route '/admin/alasan-nilai-rendah'
 */
        reasonsForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: reasons.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    reasons.form = reasonsForm
/**
* @see \App\Http\Controllers\Master\FeedbackCaseController::bulkReasons
 * @see app/Http/Controllers/Master/FeedbackCaseController.php:65
 * @route '/admin/alasan-nilai-rendah/massal'
 */
export const bulkReasons = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: bulkReasons.url(options),
    method: 'post',
})

bulkReasons.definition = {
    methods: ["post"],
    url: '/admin/alasan-nilai-rendah/massal',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Master\FeedbackCaseController::bulkReasons
 * @see app/Http/Controllers/Master/FeedbackCaseController.php:65
 * @route '/admin/alasan-nilai-rendah/massal'
 */
bulkReasons.url = (options?: RouteQueryOptions) => {
    return bulkReasons.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Master\FeedbackCaseController::bulkReasons
 * @see app/Http/Controllers/Master/FeedbackCaseController.php:65
 * @route '/admin/alasan-nilai-rendah/massal'
 */
bulkReasons.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: bulkReasons.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Master\FeedbackCaseController::bulkReasons
 * @see app/Http/Controllers/Master/FeedbackCaseController.php:65
 * @route '/admin/alasan-nilai-rendah/massal'
 */
    const bulkReasonsForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: bulkReasons.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Master\FeedbackCaseController::bulkReasons
 * @see app/Http/Controllers/Master/FeedbackCaseController.php:65
 * @route '/admin/alasan-nilai-rendah/massal'
 */
        bulkReasonsForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: bulkReasons.url(options),
            method: 'post',
        })
    
    bulkReasons.form = bulkReasonsForm
/**
* @see \App\Http\Controllers\Master\FeedbackCaseController::showReason
 * @see app/Http/Controllers/Master/FeedbackCaseController.php:45
 * @route '/admin/alasan-nilai-rendah/{case}'
 */
export const showReason = (args: { case: number | { id: number } } | [caseParam: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: showReason.url(args, options),
    method: 'get',
})

showReason.definition = {
    methods: ["get","head"],
    url: '/admin/alasan-nilai-rendah/{case}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Master\FeedbackCaseController::showReason
 * @see app/Http/Controllers/Master/FeedbackCaseController.php:45
 * @route '/admin/alasan-nilai-rendah/{case}'
 */
showReason.url = (args: { case: number | { id: number } } | [caseParam: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { case: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { case: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    case: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        case: typeof args.case === 'object'
                ? args.case.id
                : args.case,
                }

    return showReason.definition.url
            .replace('{case}', parsedArgs.case.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Master\FeedbackCaseController::showReason
 * @see app/Http/Controllers/Master/FeedbackCaseController.php:45
 * @route '/admin/alasan-nilai-rendah/{case}'
 */
showReason.get = (args: { case: number | { id: number } } | [caseParam: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: showReason.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Master\FeedbackCaseController::showReason
 * @see app/Http/Controllers/Master/FeedbackCaseController.php:45
 * @route '/admin/alasan-nilai-rendah/{case}'
 */
showReason.head = (args: { case: number | { id: number } } | [caseParam: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: showReason.url(args, options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Master\FeedbackCaseController::showReason
 * @see app/Http/Controllers/Master/FeedbackCaseController.php:45
 * @route '/admin/alasan-nilai-rendah/{case}'
 */
    const showReasonForm = (args: { case: number | { id: number } } | [caseParam: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: showReason.url(args, options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Master\FeedbackCaseController::showReason
 * @see app/Http/Controllers/Master/FeedbackCaseController.php:45
 * @route '/admin/alasan-nilai-rendah/{case}'
 */
        showReasonForm.get = (args: { case: number | { id: number } } | [caseParam: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: showReason.url(args, options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Master\FeedbackCaseController::showReason
 * @see app/Http/Controllers/Master/FeedbackCaseController.php:45
 * @route '/admin/alasan-nilai-rendah/{case}'
 */
        showReasonForm.head = (args: { case: number | { id: number } } | [caseParam: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: showReason.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    showReason.form = showReasonForm
/**
* @see \App\Http\Controllers\Master\FeedbackCaseController::updateReason
 * @see app/Http/Controllers/Master/FeedbackCaseController.php:55
 * @route '/admin/alasan-nilai-rendah/{case}'
 */
export const updateReason = (args: { case: number | { id: number } } | [caseParam: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: updateReason.url(args, options),
    method: 'post',
})

updateReason.definition = {
    methods: ["post"],
    url: '/admin/alasan-nilai-rendah/{case}',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Master\FeedbackCaseController::updateReason
 * @see app/Http/Controllers/Master/FeedbackCaseController.php:55
 * @route '/admin/alasan-nilai-rendah/{case}'
 */
updateReason.url = (args: { case: number | { id: number } } | [caseParam: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { case: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { case: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    case: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        case: typeof args.case === 'object'
                ? args.case.id
                : args.case,
                }

    return updateReason.definition.url
            .replace('{case}', parsedArgs.case.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Master\FeedbackCaseController::updateReason
 * @see app/Http/Controllers/Master/FeedbackCaseController.php:55
 * @route '/admin/alasan-nilai-rendah/{case}'
 */
updateReason.post = (args: { case: number | { id: number } } | [caseParam: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: updateReason.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Master\FeedbackCaseController::updateReason
 * @see app/Http/Controllers/Master/FeedbackCaseController.php:55
 * @route '/admin/alasan-nilai-rendah/{case}'
 */
    const updateReasonForm = (args: { case: number | { id: number } } | [caseParam: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: updateReason.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Master\FeedbackCaseController::updateReason
 * @see app/Http/Controllers/Master/FeedbackCaseController.php:55
 * @route '/admin/alasan-nilai-rendah/{case}'
 */
        updateReasonForm.post = (args: { case: number | { id: number } } | [caseParam: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: updateReason.url(args, options),
            method: 'post',
        })
    
    updateReason.form = updateReasonForm
const FeedbackCaseController = { comments, bulkComments, showComment, updateComment, reasons, bulkReasons, showReason, updateReason }

export default FeedbackCaseController