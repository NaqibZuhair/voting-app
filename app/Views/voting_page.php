<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Voting Page - E-Voting System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-dark bg-dark mb-4">
        <div class="container">
            <span class="navbar-brand">E-Voting System</span>
            <span class="navbar-text text-white">Welcome, <?= session()->get('name') ?></span>
        </div>
    </nav>

    <div class="container">
        <form action="/vote/submitVote" method="post">
            <?php foreach ($positions as $position): ?>
                <div class="card mb-4 shadow-sm">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0"><?= $position['title'] ?></h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <?php foreach ($candidates as $candidate): ?>
                                <?php if ($candidate['position_id'] == $position['id']): ?>
                                    <div class="col-md-4 mb-3">
                                        <div class="card h-100 text-center">
                                            <img src="<?= $candidate['photo'] ?: 'https://via.placeholder.com/150' ?>" class="card-img-top" alt="<?= $candidate['name'] ?>">
                                            <div class="card-body">
                                                <h6 class="card-title"><?= $candidate['name'] ?></h6>
                                                <p class="card-text small text-muted"><?= $candidate['vision'] ?></p>
                                                <div class="form-check d-inline-block">
                                                    <input class="form-check-input" type="radio" name="votes[<?= $position['id'] ?>]" value="<?= $candidate['id'] ?>" required>
                                                    <label class="form-check-label">Vote for me</label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
            <div class="text-center mb-5">
                <button type="submit" class="btn btn-success btn-lg px-5">Submit My Vote</button>
            </div>
        </form>
    </div>
</body>
</html>
