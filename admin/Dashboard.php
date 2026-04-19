
                <?php
                require_once('url.php');
include('include/header.php');
require('../DB/dbconnect.php');
                
?>
                
                <div class="row">
                    
                    <div class="col-md-4 col-sm-6 col-xs-6">
                        <div class="panel panel-back noti-box">
                            <span class="icon-box bg-color-green set-icon">
                                <i class="fa fa-tasks"></i>
                            </span>
                            <div class="text-box">
                            <p class="main-text"> Categories</p>
                                <?php 
                                $sql="select *from categories";
                                $q=$con ->prepare($sql);
                                $q->execute();
                                echo $q->rowcount()." "."categories";


                                ?>
                                <p class="main-text"></p>
                                <br>
                               

                            </div>
                            <a href="categories.php">
                                <div class="panel-footer">
                                    <span class="pull-left">View Details</span>
                                    <span class="pull-right"><i class="fa fa-arrow-circle-right"></i></span>
                                    <div class="clearfix"></div>
                                </div>
                            </a>
                        </div>
                    </div>
                      
                    <div class="col-md-4 col-sm-6 col-xs-6">
                        <div class="panel panel-back noti-box">
                            <span class="icon-box bg-color-green set-icon">
                                <i class="fa fa-tasks"></i>
                            </span>
                            <div class="text-box">
                            <p class="main-text">describe categories</p>
                            <?php 
                                $sql="select *from describe_categories";
                                $q=$con ->prepare($sql);
                                $q->execute();
                                echo $q->rowcount()." "."describe_categories";


                                ?>
                               
                                <br>
                                <br>

                            </div>
                            <a href="describe_categories.php">
                                <div class="panel-footer">
                                    <span class="pull-left">View Details</span>
                                    <span class="pull-right"><i class="fa fa-arrow-circle-right"></i></span>
                                    <div class="clearfix"></div>
                                </div>
                            </a>
                        </div>
                    </div>
                    <div class="col-md-4 col-sm-6 col-xs-6">
                        <div class="panel panel-back noti-box">
                            <span class="icon-box bg-color-green set-icon">
                                <i class="fa fa-tasks"></i>
                            </span>
                            <div class="text-box">
                                <p class="main-text">describe page</p>
                                <?php 
                                $sql="select *from describe_page";
                                $q=$con ->prepare($sql);
                                $q->execute();
                                echo $q->rowcount()." "."describe page";


                                ?>
                                <br>
                                <br>

                            </div>
                            <a href="describe_page.php">
                                <div class="panel-footer">
                                    <span class="pull-left">View Details</span>
                                    <span class="pull-right"><i class="fa fa-arrow-circle-right"></i></span>
                                    <div class="clearfix"></div>
                                </div>
                            </a>
                        </div>
                    </div>
                  
                    <div class="col-md-4 col-sm-6 col-xs-6">
                        <div class="panel panel-back noti-box">
                            <span class="icon-box bg-color-green set-icon">
                                <i class="fa fa-tasks"></i>
                            </span>
                            <div class="text-box">
                                <p class="main-text">users</p>
                                <?php 
                                $sql="select *from users";
                                $q=$con ->prepare($sql);
                                $q->execute();
                                echo $q->rowcount()." "."users";


                                ?>
                                <br>
                                <br>

                            </div>
                            <a href="users.php">
                                <div class="panel-footer">
                                    <span class="pull-left">View Details</span>
                                    <span class="pull-right"><i class="fa fa-arrow-circle-right"></i></span>
                                    <div class="clearfix"></div>
                                </div>
                            </a>
                        </div>
                    </div>
                    </div>

                </div>
                <!-- /. PAGE INNER  -->
            </div>
            <!-- /. PAGE WRAPPER  -->
        </div>

        <?php
include('include/footer.php');
?>
